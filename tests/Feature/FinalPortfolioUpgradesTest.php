<?php

namespace Tests\Feature;

use App\Mail\InquiryReplyMail;
use App\Models\PortfolioInquiry;
use App\Models\PortfolioProject;
use App\Models\PortfolioSetting;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FinalPortfolioUpgradesTest extends TestCase
{
    public function test_admin_can_update_account_credentials_and_rejects_wrong_password(): void
    {
        $uniqueEmail = 'temp-admin-'.uniqid().'@example.com';
        $updatedEmail = 'updated-admin-'.uniqid().'@example.com';
        $tempUser = User::create([
            'name' => 'Temp Admin',
            'email' => $uniqueEmail,
            'password' => Hash::make('OldSecret123!'),
        ]);

        try {
            $badResp = $this->actingAs($tempUser)->postJson('/dashboard/account/update', [
                'name' => 'Updated Name',
                'email' => $updatedEmail,
                'current_password' => 'WrongPassword999',
            ]);
            $badResp->assertStatus(422)
                ->assertJson(['success' => false]);

            $okResp = $this->actingAs($tempUser)->postJson('/dashboard/account/update', [
                'name' => 'Irfan Updated',
                'email' => $updatedEmail,
                'current_password' => 'OldSecret123!',
                'new_password' => 'NewSecret456!',
                'new_password_confirmation' => 'NewSecret456!',
            ]);

            $okResp->assertOk()
                ->assertJson([
                    'success' => true,
                    'user' => [
                        'name' => 'Irfan Updated',
                        'email' => $updatedEmail,
                    ],
                ]);

            $tempUser->refresh();
            $this->assertSame('Irfan Updated', $tempUser->name);
            $this->assertSame($updatedEmail, $tempUser->email);
            $this->assertTrue(Hash::check('NewSecret456!', $tempUser->password));
        } finally {
            $tempUser->delete();
        }
    }

    public function test_admin_can_reply_to_inquiry_from_cms_and_telegram_webhook(): void
    {
        Mail::fake();
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true, 'result' => true], 200),
        ]);

        $origToken = PortfolioSetting::where('key', 'telegram_bot_token')->value('value');
        $origChatId = PortfolioSetting::where('key', 'telegram_chat_id')->value('value');

        $tempUser = User::create([
            'name' => 'Reply Tester',
            'email' => 'reply-tester-'.uniqid().'@example.com',
            'password' => Hash::make('Password123!'),
        ]);

        $inquiry = PortfolioInquiry::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.client@example.com',
            'category' => 'Web Application',
            'message' => 'Halo Irfan, saya tertarik membuat aplikasi web Laravel.',
            'is_read' => false,
            'status' => 'new',
        ]);

        try {
            PortfolioSetting::updateOrCreate(['key' => 'telegram_bot_token'], ['value' => '123456:TEST_TOKEN']);
            PortfolioSetting::updateOrCreate(['key' => 'telegram_chat_id'], ['value' => '99887766']);

            $cmsReply = $this->actingAs($tempUser)->postJson("/dashboard/inquiries/{$inquiry->id}/reply", [
                'subject' => 'Re: Web Application — Muhammad Irfan Akbar',
                'reply_message' => 'Halo Pak Budi, terima kasih! Mari kita jadwalkan diskusi.',
            ]);

            $cmsReply->assertOk()
                ->assertJson([
                    'success' => true,
                    'status' => 'contacted',
                ]);

            Mail::assertSent(InquiryReplyMail::class, function (InquiryReplyMail $mail) use ($inquiry) {
                return $mail->hasTo('budi.client@example.com')
                    && $mail->inquiry->id === $inquiry->id;
            });

            $inquiry->refresh();
            $this->assertTrue((bool) $inquiry->is_read);
            $this->assertSame('contacted', $inquiry->status);

            // Reset status to new and test Telegram /reply command
            $inquiry->update(['status' => 'new', 'is_read' => false]);
            $adminChatId = env('TELEGRAM_CHAT_ID') ?: '99887766';

            $tgReply = $this->postJson('/telegram/webhook', [
                'message' => [
                    'chat' => ['id' => $adminChatId],
                    'text' => "/reply {$inquiry->id} Siap Pak Budi, email balasan terkirim via Telegram!",
                ],
            ]);

            $tgReply->assertOk();
            Mail::assertSent(InquiryReplyMail::class, 2);

            $inquiry->refresh();
            $this->assertSame('contacted', $inquiry->status);
            $this->assertTrue((bool) $inquiry->is_read);
        } finally {
            $inquiry->delete();
            $tempUser->delete();
            if ($origToken === null) {
                PortfolioSetting::where('key', 'telegram_bot_token')->delete();
            } else {
                PortfolioSetting::updateOrCreate(['key' => 'telegram_bot_token'], ['value' => $origToken]);
            }
            if ($origChatId === null) {
                PortfolioSetting::where('key', 'telegram_chat_id')->delete();
            } else {
                PortfolioSetting::updateOrCreate(['key' => 'telegram_chat_id'], ['value' => $origChatId]);
            }
            Cache::forget('portfolio_data');
        }
    }

    public function test_case_study_renders_video_gallery_lightbox_and_custom_error_pages_render(): void
    {
        $project = PortfolioProject::create([
            'title_en' => 'Smart Gallery Case Study',
            'title_id' => 'Studi Kasus Galeri Pintar',
            'category' => 'FULL-STACK WEB',
            'year' => '2026',
            'image' => '/portfolio/fix.jpg',
            'description_en' => 'Testing multi-screenshot gallery and embedded YouTube walkthrough.',
            'description_id' => 'Pengujian galeri multi-tangkapan layar dan video demo YouTube.',
            'tags' => 'Laravel, Tailwind CSS',
            'link' => 'https://example.com',
            'demo_video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'gallery_images' => "/portfolio/fix.jpg\n/portfolio/profile.jpg",
        ]);

        try {
            Cache::forget('portfolio_data');

            $resp = $this->get("/projects/{$project->id}");
            $resp->assertOk()
                ->assertSee('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', false)
                ->assertSee('VISUAL GALLERY // SCREENSHOTS', false)
                ->assertSee('id="project-lightbox"', false);

            $html500 = view('errors.500')->render();
            $this->assertStringContainsString('bot-mascot-16-sprite.jpg', $html500);
            $this->assertStringContainsString('500', $html500);

            $html503 = view('errors.503')->render();
            $this->assertStringContainsString('bot-mascot-16-sprite.jpg', $html503);
            $this->assertStringContainsString('503', $html503);
        } finally {
            $project->delete();
            Cache::forget('portfolio_data');
        }
    }
}

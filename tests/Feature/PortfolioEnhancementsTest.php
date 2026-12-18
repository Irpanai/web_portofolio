<?php

namespace Tests\Feature;

use App\Mail\NewInquiryMail;
use App\Models\PortfolioInquiry;
use App\Models\PortfolioProject;
use App\Models\PortfolioSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PortfolioEnhancementsTest extends TestCase
{
    public function test_project_case_study_page_renders_and_returns_404_when_missing(): void
    {
        $project = PortfolioProject::create([
            'title_en' => 'Huma Smart Farming Test',
            'title_id' => 'Huma Smart Farming Test ID',
            'description_en' => 'IoT and Fuzzy Mamdani expert system.',
            'category' => 'AI & IoT',
            'year' => '2025',
            'tags' => 'Laravel, Flutter, ESP32',
        ]);

        try {
            \Illuminate\Support\Facades\Cache::forget('portfolio_data');
            $this->get(route('projects.show', $project->id))
                ->assertOk()
                ->assertSee('Huma Smart Farming Test')
                ->assertSee('Laravel');

            $this->get(route('projects.show', 999999))->assertNotFound();
        } finally {
            $project->delete();
            \Illuminate\Support\Facades\Cache::forget('portfolio_data');
        }
    }

    public function test_sitemap_and_offline_routes_render_successfully(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false)
            ->assertSee('/journey');

        $this->get('/offline')
            ->assertOk()
            ->assertSee('Koneksi Terputus');
    }

    public function test_inquiry_dispatches_email_and_telegram_notifications(): void
    {
        Mail::fake();
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true], 200),
        ]);

        $origEmail = PortfolioSetting::where('key', 'contact_email')->value('value');
        $origToken = PortfolioSetting::where('key', 'telegram_bot_token')->value('value');
        $origChatId = PortfolioSetting::where('key', 'telegram_chat_id')->value('value');

        PortfolioSetting::updateOrCreate(['key' => 'contact_email'], ['value' => 'owner@example.com']);
        PortfolioSetting::updateOrCreate(['key' => 'telegram_bot_token'], ['value' => '12345:TEST_TOKEN']);
        PortfolioSetting::updateOrCreate(['key' => 'telegram_chat_id'], ['value' => '99887766']);

        try {
            $this->postJson('/inquiry', [
                'name' => 'Budi Test',
                'email' => 'budi.test@example.com',
                'category' => 'Full Web Development',
                'message' => 'Need a Laravel portfolio system.',
            ])->assertOk()->assertJson(['success' => true]);

            Mail::assertSent(NewInquiryMail::class, function (NewInquiryMail $mail) {
                return $mail->hasTo('owner@example.com')
                    && $mail->inquiry->name === 'Budi Test';
            });

            Http::assertSent(function ($request) {
                return str_contains($request->url(), 'api.telegram.org/bot12345:TEST_TOKEN/sendMessage')
                    && $request['chat_id'] === '99887766'
                    && str_contains($request['text'], 'Budi Test');
            });
        } finally {
            PortfolioInquiry::where('email', 'budi.test@example.com')->delete();
            $this->restoreSetting('contact_email', $origEmail);
            $this->restoreSetting('telegram_bot_token', $origToken);
            $this->restoreSetting('telegram_chat_id', $origChatId);
        }
    }

    public function test_analytics_counters_increment_on_visits_and_ai_chat(): void
    {
        $origHome = PortfolioSetting::where('key', 'analytics_home_views')->value('value');
        $origAi = PortfolioSetting::where('key', 'analytics_ai_chats')->value('value');

        try {
            $beforeHome = (int) ($origHome ?? 0);
            $beforeAi = (int) ($origAi ?? 0);

            $this->get('/')->assertOk();
            $this->postJson('/chat', ['message' => 'Apa keahlian Irfan?', 'lang' => 'id'])->assertOk();

            $this->assertSame((string) ($beforeHome + 1), PortfolioSetting::where('key', 'analytics_home_views')->value('value'));
            $this->assertSame((string) ($beforeAi + 1), PortfolioSetting::where('key', 'analytics_ai_chats')->value('value'));
        } finally {
            $this->restoreSetting('analytics_home_views', $origHome);
            $this->restoreSetting('analytics_ai_chats', $origAi);
        }
    }

    private function restoreSetting(string $key, ?string $value): void
    {
        if ($value === null) {
            PortfolioSetting::where('key', $key)->delete();
        } else {
            PortfolioSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}

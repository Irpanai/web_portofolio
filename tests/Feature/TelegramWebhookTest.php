<?php

namespace Tests\Feature;

use App\Models\AiChatLog;
use App\Models\PortfolioInquiry;
use App\Models\PortfolioSetting;
use App\Models\PortfolioTestimonial;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TelegramWebhookTest extends TestCase
{
    public function test_telegram_webhook_commands_callbacks_ai_and_set_webhook(): void
    {
        $origToken = PortfolioSetting::where('key', 'telegram_bot_token')->value('value');
        $origChatId = PortfolioSetting::where('key', 'telegram_chat_id')->value('value');
        $origAiCount = PortfolioSetting::where('key', 'analytics_ai_chats')->value('value');

        $testi = PortfolioTestimonial::create([
            'name' => 'TG Reviewer',
            'role' => 'Founder',
            'project' => 'Web App',
            'rating' => 5,
            'quote' => 'Testing Telegram inline approval workflow.',
            'status' => 'pending',
        ]);

        $inquiry = PortfolioInquiry::create([
            'name' => 'TG Client',
            'email' => 'tgclient@example.com',
            'category' => 'Web App',
            'message' => 'Testing Telegram inquiry status callback.',
            'status' => 'new',
            'is_read' => false,
        ]);

        $beforeLogIds = AiChatLog::pluck('id')->all();

        try {
            PortfolioSetting::updateOrCreate(['key' => 'telegram_bot_token'], ['value' => '123456:test-token']);
            PortfolioSetting::updateOrCreate(['key' => 'telegram_chat_id'], ['value' => '8979934843']);

            Http::fake([
                'api.telegram.org/*' => Http::response(['ok' => true], 200),
            ]);

            // 1. Admin /stats command
            $this->postJson('/telegram/webhook', [
                'message' => [
                    'chat' => ['id' => 8979934843],
                    'text' => '/stats',
                ],
            ])->assertStatus(200)->assertJson(['ok' => true]);

            Http::assertSent(fn ($req) => str_contains($req->url(), '/sendMessage')
                && str_contains((string) ($req['text'] ?? ''), 'Portfolio Telemetry'));

            // 2. Non-admin /stats command blocked
            $this->postJson('/telegram/webhook', [
                'message' => [
                    'chat' => ['id' => 111222333],
                    'text' => '/stats',
                ],
            ])->assertStatus(200);

            Http::assertSent(fn ($req) => (string) ($req['chat_id'] ?? '') === '111222333'
                && str_contains((string) ($req['text'] ?? ''), 'Perintah admin'));

            // 3. Inline callback approves pending testimonial
            $this->postJson('/telegram/webhook', [
                'callback_query' => [
                    'id' => 'cb-1',
                    'data' => "testi:approved:{$testi->id}",
                    'message' => [
                        'message_id' => 99,
                        'chat' => ['id' => 8979934843],
                    ],
                ],
            ])->assertStatus(200);

            $testi->refresh();
            $this->assertSame('approved', $testi->status);

            // 4. Inline callback updates inquiry pipeline status
            $this->postJson('/telegram/webhook', [
                'callback_query' => [
                    'id' => 'cb-2',
                    'data' => "inq:in_progress:{$inquiry->id}",
                    'message' => [
                        'message_id' => 100,
                        'chat' => ['id' => 8979934843],
                    ],
                ],
            ])->assertStatus(200);

            $inquiry->refresh();
            $this->assertSame('in_progress', $inquiry->status);
            $this->assertTrue((bool) $inquiry->is_read);

            // 5. Free-form message uses AI Assistant & logs chat
            $this->postJson('/telegram/webhook', [
                'message' => [
                    'chat' => ['id' => 111222333],
                    'text' => 'Apa saja keahlian Irfan?',
                ],
            ])->assertStatus(200);

            $newLogs = AiChatLog::whereNotIn('id', $beforeLogIds)->get();
            $this->assertGreaterThanOrEqual(1, $newLogs->count());

            // 6. CMS Set Webhook endpoint
            $user = User::factory()->make();
            $this->actingAs($user)
                ->postJson('/dashboard/telegram/set-webhook', [
                    'token' => '123456:test-token',
                    'webhook_url' => 'https://irpanai.vercel.app/telegram/webhook',
                ])
                ->assertStatus(200)
                ->assertJson(['success' => true]);
        } finally {
            $testi->delete();
            $inquiry->delete();
            AiChatLog::whereNotIn('id', $beforeLogIds)->delete();

            foreach ([
                'telegram_bot_token' => $origToken,
                'telegram_chat_id' => $origChatId,
                'analytics_ai_chats' => $origAiCount,
            ] as $key => $val) {
                if ($val !== null) {
                    PortfolioSetting::updateOrCreate(['key' => $key], ['value' => $val]);
                } else {
                    PortfolioSetting::where('key', $key)->delete();
                }
            }
            Cache::forget('portfolio_data');
        }
    }
}

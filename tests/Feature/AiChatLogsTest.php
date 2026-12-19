<?php

namespace Tests\Feature;

use App\Models\AiChatLog;
use App\Models\PortfolioSetting;
use App\Models\User;
use Tests\TestCase;

class AiChatLogsTest extends TestCase
{
    public function test_chat_endpoint_records_log_and_dashboard_can_export_and_delete(): void
    {
        $origChats = PortfolioSetting::where('key', 'analytics_ai_chats')->value('value');
        $logId = null;

        try {
            $response = $this->postJson('/chat', [
                'message' => 'Apa saja keahlian utama Muhammad Irfan Akbar?',
                'lang' => 'id',
            ]);

            $response->assertStatus(200)
                ->assertJson(['success' => true]);

            $logId = $response->json('log_id');
            $this->assertNotNull($logId);

            $log = AiChatLog::find($logId);
            $this->assertNotNull($log);
            $this->assertSame('Apa saja keahlian utama Muhammad Irfan Akbar?', $log->user_message);
            $this->assertSame('id', $log->lang);
            $this->assertNotEmpty($log->bot_reply);

            $user = User::factory()->make();

            $this->actingAs($user)
                ->get('/dashboard')
                ->assertStatus(200)
                ->assertSee('AI Chat Logs');

            $csv = $this->actingAs($user)->get('/dashboard/chat-logs/export');
            $csv->assertStatus(200);
            $this->assertStringContainsString('text/csv', (string) $csv->headers->get('Content-Type'));
            $this->assertStringContainsString('user_message,bot_reply', $csv->getContent());

            $this->actingAs($user)
                ->deleteJson("/dashboard/chat-logs/{$logId}")
                ->assertStatus(200)
                ->assertJson(['success' => true]);

            $this->assertNull(AiChatLog::find($logId));
            $logId = null;
        } finally {
            if ($logId !== null) {
                AiChatLog::where('id', $logId)->delete();
            }

            if ($origChats !== null) {
                PortfolioSetting::updateOrCreate(['key' => 'analytics_ai_chats'], ['value' => $origChats]);
            } else {
                PortfolioSetting::where('key', 'analytics_ai_chats')->delete();
            }
        }
    }
}

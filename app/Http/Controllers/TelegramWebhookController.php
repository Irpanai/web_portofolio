<?php

namespace App\Http\Controllers;

use App\Mail\InquiryReplyMail;
use App\Models\AiChatLog;
use App\Models\GuestbookEntry;
use App\Models\PortfolioInquiry;
use App\Models\PortfolioSetting;
use App\Models\PortfolioTestimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class TelegramWebhookController extends Controller
{
    public function handle(Request $request): JsonResponse
    {
        $token = $this->getToken();
        $adminChatId = $this->getAdminChatId();

        if (empty($token)) {
            return response()->json(['ok' => true]);
        }

        // Verify Telegram secret token if present in header
        $expectedSecret = $this->getWebhookSecret();
        $providedSecret = (string) $request->header('X-Telegram-Bot-Api-Secret-Token', '');
        if ($providedSecret !== '' && ! hash_equals($expectedSecret, $providedSecret)) {
            return response()->json(['ok' => false, 'message' => 'Invalid secret token.'], 403);
        }

        $update = $request->all();

        if (isset($update['callback_query'])) {
            $this->handleCallbackQuery($update['callback_query'], $token, $adminChatId);

            return response()->json(['ok' => true]);
        }

        if (isset($update['message']['text']) && isset($update['message']['chat']['id'])) {
            $chatId = (string) $update['message']['chat']['id'];
            $text = trim((string) $update['message']['text']);
            $isAdmin = ! empty($adminChatId) && $chatId === (string) $adminChatId;

            $this->handleTextMessage($chatId, $text, $isAdmin, $token);
        }

        return response()->json(['ok' => true]);
    }

    public function setWebhook(Request $request): JsonResponse
    {
        $token = trim((string) ($request->input('token') ?: $this->getToken()));
        if (empty($token)) {
            return response()->json(['success' => false, 'message' => 'Telegram Bot Token is empty.'], 422);
        }

        $webhookUrl = trim((string) ($request->input('webhook_url') ?: route('telegram.webhook')));
        if (str_starts_with($webhookUrl, 'http://') && ! str_contains($webhookUrl, '127.0.0.1') && ! str_contains($webhookUrl, 'localhost')) {
            $webhookUrl = 'https://'.substr($webhookUrl, 7);
        }

        try {
            $resp = Http::timeout(5)->post("https://api.telegram.org/bot{$token}/setWebhook", [
                'url' => $webhookUrl,
                'secret_token' => $this->getWebhookSecret(),
                'allowed_updates' => ['message', 'callback_query'],
            ]);

            if ($resp->successful() && ($resp->json('ok') === true)) {
                return response()->json([
                    'success' => true,
                    'message' => 'Webhook registered: '.$webhookUrl,
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => $resp->json('description') ?: 'Failed to register webhook.',
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Connection error: '.$e->getMessage(),
            ], 500);
        }
    }

    private function handleCallbackQuery(array $callback, string $token, ?string $adminChatId): void
    {
        $callbackId = (string) ($callback['id'] ?? '');
        $chatId = (string) ($callback['message']['chat']['id'] ?? '');
        $messageId = (int) ($callback['message']['message_id'] ?? 0);
        $data = (string) ($callback['data'] ?? '');

        if (empty($adminChatId) || $chatId !== (string) $adminChatId) {
            $this->answerCallback($token, $callbackId, '⛔ Admin only action.');

            return;
        }

        $parts = explode(':', $data);
        $scope = $parts[0] ?? '';

        if ($scope === 'testi' && count($parts) === 3) {
            $status = $parts[1];
            $id = (int) $parts[2];
            if (in_array($status, ['approved', 'rejected'], true)) {
                $testi = PortfolioTestimonial::find($id);
                if (! $testi) {
                    $this->answerCallback($token, $callbackId, 'Testimonial not found.');

                    return;
                }
                $testi->update(['status' => $status]);
                Cache::forget('portfolio_data');

                $badge = $status === 'approved' ? '✅ APPROVED (Live on Web)' : '❌ REJECTED (Hidden)';
                $this->answerCallback($token, $callbackId, $badge);
                if ($messageId > 0) {
                    $this->editMessageReplyMarkup($token, $chatId, $messageId, [
                        'inline_keyboard' => [
                            [['text' => $badge, 'callback_data' => 'noop']],
                        ],
                    ]);
                }
            }

            return;
        }

        if ($scope === 'inq' && count($parts) === 3) {
            $status = $parts[1];
            $id = (int) $parts[2];
            if (in_array($status, ['contacted', 'in_progress', 'archived'], true)) {
                $inq = PortfolioInquiry::find($id);
                if (! $inq) {
                    $this->answerCallback($token, $callbackId, 'Inquiry not found.');

                    return;
                }
                $inq->update(['status' => $status, 'is_read' => true]);
                $label = '📌 Status: '.strtoupper(str_replace('_', ' ', $status));
                $this->answerCallback($token, $callbackId, $label);
                if ($messageId > 0) {
                    $this->editMessageReplyMarkup($token, $chatId, $messageId, [
                        'inline_keyboard' => [
                            [['text' => $label, 'callback_data' => 'noop']],
                        ],
                    ]);
                }
            }

            return;
        }

        if ($scope === 'guestbook' && ($parts[1] ?? '') === 'delete' && isset($parts[2])) {
            $id = (int) $parts[2];
            $entry = GuestbookEntry::find($id);
            if ($entry) {
                $entry->delete();
            }
            $this->answerCallback($token, $callbackId, '🗑 Deleted from Guestbook');
            if ($messageId > 0) {
                $this->editMessageReplyMarkup($token, $chatId, $messageId, [
                    'inline_keyboard' => [
                        [['text' => '🗑 Deleted from Guestbook', 'callback_data' => 'noop']],
                    ],
                ]);
            }

            return;
        }

        if ($scope === 'cmd' && isset($parts[1])) {
            $this->answerCallback($token, $callbackId, 'Loading...');
            $this->handleTextMessage($chatId, '/'.$parts[1], true, $token);

            return;
        }

        $this->answerCallback($token, $callbackId, 'OK');
    }

    private function handleTextMessage(string $chatId, string $text, bool $isAdmin, string $token): void
    {
        $lower = mb_strtolower($text);

        if ($lower === '/start' || $lower === '/menu' || $lower === '/help') {
            $menuText = "⚡ <b>ARCH.01 // Portfolio Bot</b>\n\n"
                .'Pilih perintah cepat di bawah atau ketik pertanyaan apa saja untuk berbicara dengan <b>IRFAN.AI</b>:';

            $keyboard = $isAdmin ? [
                'inline_keyboard' => [
                    [
                        ['text' => '📊 Stats', 'callback_data' => 'cmd:stats'],
                        ['text' => '📩 Inbox', 'callback_data' => 'cmd:inbox'],
                    ],
                    [
                        ['text' => '🌟 Pending Reviews', 'callback_data' => 'cmd:pending'],
                        ['text' => '🧹 Clear Cache', 'callback_data' => 'cmd:clearcache'],
                    ],
                    [
                        ['text' => '🟢 Set Online', 'callback_data' => 'cmd:status online'],
                        ['text' => '🔴 Set Busy', 'callback_data' => 'cmd:status busy'],
                    ],
                ],
            ] : null;

            $this->sendMessage($token, $chatId, $menuText, $keyboard);

            return;
        }

        if (str_starts_with($lower, '/')) {
            if (! $isAdmin) {
                $this->sendMessage($token, $chatId, '⛔ Perintah admin hanya dapat digunakan oleh pemilik portofolio. Silakan ketik pertanyaan bebas untuk berbicara dengan AI Assistant!');

                return;
            }

            if ($lower === '/stats') {
                $home = (int) (PortfolioSetting::where('key', 'analytics_home_views')->value('value') ?? 0);
                $journey = (int) (PortfolioSetting::where('key', 'analytics_journey_views')->value('value') ?? 0);
                $proj = (int) (PortfolioSetting::where('key', 'analytics_project_views')->value('value') ?? 0);
                $chats = (int) (PortfolioSetting::where('key', 'analytics_ai_chats')->value('value') ?? 0);
                $inqTotal = PortfolioInquiry::count();
                $inqNew = PortfolioInquiry::where('is_read', false)->count();
                $pendingRev = PortfolioTestimonial::where('status', 'pending')->count();
                $avail = (PortfolioSetting::where('key', 'hero_availability_status')->value('value') ?? '1') === '1';

                $msg = "📊 <b>Portfolio Telemetry</b>\n\n"
                    ."🏠 <b>Home Views:</b> {$home}\n"
                    ."🧭 <b>Journey Views:</b> {$journey}\n"
                    ."📁 <b>Case Study Views:</b> {$proj}\n"
                    ."🤖 <b>AI Bot Chats:</b> {$chats}\n"
                    ."📩 <b>Inquiries:</b> {$inqTotal} ({$inqNew} unread)\n"
                    ."🌟 <b>Pending Reviews:</b> {$pendingRev}\n"
                    .'⚡ <b>Status:</b> '.($avail ? '🟢 ONLINE' : '🔴 BUSY');

                $this->sendMessage($token, $chatId, $msg);

                return;
            }

            if ($lower === '/inbox') {
                $items = PortfolioInquiry::latest()->limit(5)->get();
                if ($items->isEmpty()) {
                    $this->sendMessage($token, $chatId, '📭 Belum ada pesan masuk.');

                    return;
                }

                $lines = ["📩 <b>5 Inquiry Terbaru</b>\n"];
                foreach ($items as $i => $item) {
                    $st = strtoupper(str_replace('_', ' ', $item->status ?? 'new'));
                    $lines[] = "#{$item->id} · <b>".e($item->name).'</b> ('.e($item->email).")\n   🏷 ".e($item->category ?: 'General')." · <code>{$st}</code>";
                }
                $lines[] = '💡 <i>Balas cepat:</i> <code>/reply ID pesan Anda</code>';
                $this->sendMessage($token, $chatId, implode("\n\n", $lines));

                return;
            }

            if (str_starts_with($lower, '/reply ')) {
                $rest = trim(substr($text, 7));
                $parts = preg_split('/\s+/', $rest, 2);
                $inqId = isset($parts[0]) ? (int) ltrim($parts[0], '#') : 0;
                $replyBody = trim((string) ($parts[1] ?? ''));

                if ($inqId <= 0 || $replyBody === '') {
                    $this->sendMessage($token, $chatId, 'Format: <code>/reply ID pesan balasan</code>');

                    return;
                }

                $inq = PortfolioInquiry::find($inqId);
                if (! $inq) {
                    $this->sendMessage($token, $chatId, "❌ Inquiry #{$inqId} tidak ditemukan.");

                    return;
                }

                try {
                    $senderName = PortfolioSetting::where('key', 'hero_name')->value('value') ?: 'Muhammad Irfan Akbar, S.Tr.Kom.';
                    $subject = 'Re: '.($inq->category ?: 'Portfolio Collaboration').' — '.$senderName;
                    Mail::to($inq->email)->send(new InquiryReplyMail($inq, $subject, $replyBody, (string) $senderName));

                    $inq->update([
                        'is_read' => true,
                        'status' => ($inq->status ?? 'new') === 'new' ? 'contacted' : $inq->status,
                    ]);
                    $this->sendMessage($token, $chatId, '✅ Email balasan terkirim ke <b>'.e($inq->email)."</b> (Inquiry #{$inq->id} → CONTACTED).");
                } catch (\Throwable $e) {
                    $this->sendMessage($token, $chatId, '❌ Gagal mengirim email: '.e($e->getMessage()));
                }

                return;
            }

            if ($lower === '/pending') {
                $pending = PortfolioTestimonial::where('status', 'pending')->latest()->limit(5)->get();
                if ($pending->isEmpty()) {
                    $this->sendMessage($token, $chatId, '✅ Tidak ada testimoni yang menunggu ACC.');

                    return;
                }

                foreach ($pending as $t) {
                    $msg = "🌟 <b>Pending Review #{$t->id}</b>\n\n"
                        .'👤 <b>'.e($t->name).'</b> ('.e($t->role ?: 'Client').")\n"
                        .'⭐ Rating: '.$t->rating."/5\n\n"
                        .'💬 "'.e($t->quote).'"';
                    $this->sendMessage($token, $chatId, $msg, [
                        'inline_keyboard' => [[
                            ['text' => '✅ ACC / Approve', 'callback_data' => "testi:approved:{$t->id}"],
                            ['text' => '❌ Reject', 'callback_data' => "testi:rejected:{$t->id}"],
                        ]],
                    ]);
                }

                return;
            }

            if (str_starts_with($lower, '/status')) {
                $arg = trim(substr($lower, 7));
                if (in_array($arg, ['online', 'busy'], true)) {
                    $val = $arg === 'online' ? '1' : '0';
                    PortfolioSetting::updateOrCreate(['key' => 'hero_availability_status'], ['value' => $val]);
                    Cache::forget('portfolio_data');
                    $this->sendMessage($token, $chatId, '⚡ Status Hero diubah menjadi: '.($val === '1' ? '🟢 ONLINE (Available)' : '🔴 BUSY (Standby)'));

                    return;
                }
                $this->sendMessage($token, $chatId, 'Gunakan: <code>/status online</code> atau <code>/status busy</code>');

                return;
            }

            if ($lower === '/clearcache') {
                Cache::forget('portfolio_data');
                $this->sendMessage($token, $chatId, '🧹 Cache <code>portfolio_data</code> berhasil dibersihkan!');

                return;
            }

            $this->sendMessage($token, $chatId, 'Perintah tidak dikenali. Ketik /menu untuk melihat daftar perintah.');

            return;
        }

        // Free-form text -> Portfolio AI Assistant
        $startedAt = microtime(true);
        $ai = app(AiChatController::class)->generateReply($text, 'id');
        $elapsedMs = max(1, (int) round((microtime(true) - $startedAt) * 1000));

        try {
            AiChatLog::create([
                'visitor_hash' => substr(hash('sha256', 'tg:'.$chatId.'|'.config('app.key')), 0, 16),
                'user_message' => $text,
                'bot_reply' => $ai['reply'],
                'lang' => $ai['lang'],
                'source' => 'tg-'.$ai['source'],
                'response_ms' => $elapsedMs,
            ]);
        } catch (\Throwable $e) {
            // Non-blocking log
        }

        $this->sendMessage($token, $chatId, $ai['reply']);
    }

    private function sendMessage(string $token, string $chatId, string $text, ?array $replyMarkup = null): void
    {
        try {
            $payload = [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
            ];
            if ($replyMarkup !== null) {
                $payload['reply_markup'] = $replyMarkup;
            }
            Http::timeout(4)->post("https://api.telegram.org/bot{$token}/sendMessage", $payload);
        } catch (\Throwable $e) {
            // Non-blocking
        }
    }

    private function answerCallback(string $token, string $callbackId, string $text): void
    {
        if ($callbackId === '') {
            return;
        }
        try {
            Http::timeout(3)->post("https://api.telegram.org/bot{$token}/answerCallbackQuery", [
                'callback_query_id' => $callbackId,
                'text' => $text,
            ]);
        } catch (\Throwable $e) {
            // Non-blocking
        }
    }

    private function editMessageReplyMarkup(string $token, string $chatId, int $messageId, array $replyMarkup): void
    {
        try {
            Http::timeout(3)->post("https://api.telegram.org/bot{$token}/editMessageReplyMarkup", [
                'chat_id' => $chatId,
                'message_id' => $messageId,
                'reply_markup' => $replyMarkup,
            ]);
        } catch (\Throwable $e) {
            // Non-blocking
        }
    }

    private function getToken(): ?string
    {
        return env('TELEGRAM_BOT_TOKEN') ?: PortfolioSetting::where('key', 'telegram_bot_token')->value('value');
    }

    private function getAdminChatId(): ?string
    {
        return env('TELEGRAM_CHAT_ID') ?: PortfolioSetting::where('key', 'telegram_chat_id')->value('value');
    }

    private function getWebhookSecret(): string
    {
        return substr(hash_hmac('sha256', 'telegram-webhook', (string) config('app.key')), 0, 32);
    }
}

<?php

namespace App\Http\Controllers;

use App\Mail\NewInquiryMail;
use App\Models\PortfolioInquiry;
use App\Models\PortfolioSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        if (! empty($request->input('website'))) {
            return response()->json(['success' => true, 'message' => 'Message sent successfully.']);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'category' => 'nullable|string|max:255',
            'message' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $data = $validator->validated();
        $data['status'] = 'new';
        $inquiry = PortfolioInquiry::create($data);

        $this->notifyViaTelegram($inquiry);
        $this->notifyViaEmail($inquiry);

        return response()->json(['success' => true, 'message' => 'Message sent successfully.']);
    }

    private function notifyViaTelegram(PortfolioInquiry $inquiry): void
    {
        try {
            $token = env('TELEGRAM_BOT_TOKEN') ?: PortfolioSetting::where('key', 'telegram_bot_token')->value('value');
            $chatId = env('TELEGRAM_CHAT_ID') ?: PortfolioSetting::where('key', 'telegram_chat_id')->value('value');

            if (empty($token) || empty($chatId)) {
                return;
            }

            $text = "📩 <b>New Portfolio Inquiry #{$inquiry->id}</b>\n\n"
                .'👤 <b>Name:</b> '.e($inquiry->name)."\n"
                .'📧 <b>Email:</b> '.e($inquiry->email)."\n"
                .'🏷 <b>Scope:</b> '.e($inquiry->category ?: 'General')."\n\n"
                ."💬 <b>Message:</b>\n".e($inquiry->message);

            Http::timeout(4)->post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $text,
                'parse_mode' => 'HTML',
                'reply_markup' => [
                    'inline_keyboard' => [[
                        ['text' => '👀 Contacted', 'callback_data' => "inq:contacted:{$inquiry->id}"],
                        ['text' => '🚀 In Progress', 'callback_data' => "inq:in_progress:{$inquiry->id}"],
                        ['text' => '📦 Archive', 'callback_data' => "inq:archived:{$inquiry->id}"],
                    ]],
                ],
            ]);
        } catch (\Throwable $e) {
            Log::warning('Telegram inquiry notification failed: '.$e->getMessage());
        }
    }

    private function notifyViaEmail(PortfolioInquiry $inquiry): void
    {
        try {
            $recipient = env('INQUIRY_NOTIFY_EMAIL')
                ?: PortfolioSetting::where('key', 'contact_email')->value('value')
                ?: 'muhammad.irfnak@gmail.com';

            if (! empty($recipient) && filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                Mail::to($recipient)->send(new NewInquiryMail($inquiry));
            }
        } catch (\Throwable $e) {
            Log::warning('Email inquiry notification failed: '.$e->getMessage());
        }
    }

    public function markAsRead(Request $request, $id)
    {
        $inquiry = PortfolioInquiry::findOrFail($id);
        $inquiry->update([
            'is_read' => true,
            'status' => $inquiry->status === 'new' ? 'contacted' : $inquiry->status,
        ]);

        return response()->json(['success' => true, 'status' => $inquiry->status]);
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,contacted,in_progress,archived',
        ]);

        $inquiry = PortfolioInquiry::findOrFail($id);
        $inquiry->update([
            'status' => $validated['status'],
            'is_read' => $validated['status'] !== 'new' ? true : $inquiry->is_read,
        ]);

        return response()->json([
            'success' => true,
            'status' => $inquiry->status,
            'is_read' => $inquiry->is_read,
        ]);
    }

    public function destroy($id)
    {
        $inquiry = PortfolioInquiry::findOrFail($id);
        $inquiry->delete();

        return response()->json(['success' => true]);
    }
}

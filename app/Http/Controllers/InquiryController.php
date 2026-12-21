<?php

namespace App\Http\Controllers;

use App\Mail\BookingConfirmationMail;
use App\Mail\InquiryReplyMail;
use App\Mail\NewInquiryMail;
use App\Models\PortfolioInquiry;
use App\Models\PortfolioSetting;
use Carbon\Carbon;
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

    public function reply(Request $request, int $id)
    {
        $validated = $request->validate([
            'subject' => 'required|string|max:200',
            'reply_message' => 'required|string|min:3|max:5000',
        ]);

        $inquiry = PortfolioInquiry::findOrFail($id);
        $senderName = PortfolioSetting::where('key', 'hero_name')->value('value') ?: 'Muhammad Irfan Akbar, S.Tr.Kom.';

        try {
            Mail::to($inquiry->email)->send(new InquiryReplyMail(
                $inquiry,
                trim($validated['subject']),
                trim($validated['reply_message']),
                (string) $senderName
            ));
        } catch (\Throwable $e) {
            Log::error('Failed sending inquiry reply email: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to send email: '.$e->getMessage(),
            ], 500);
        }

        $nextStatus = ($inquiry->status ?? 'new') === 'new' ? 'contacted' : $inquiry->status;
        $inquiry->update([
            'is_read' => true,
            'status' => $nextStatus,
        ]);

        return response()->json([
            'success' => true,
            'status' => $inquiry->status,
            'is_read' => true,
            'message' => 'Email reply sent to '.$inquiry->email,
        ]);
    }

    public function storeBooking(Request $request)
    {
        if (! empty($request->input('website'))) {
            return response()->json(['success' => true, 'message' => 'Booking confirmed.']);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:255',
            'day' => 'required|date',
            'slot' => 'required|string|max:80',
            'duration' => 'required|integer|in:15,30,60',
            'channel' => 'required|string|max:60',
            'notes' => 'required|string|min:5|max:2000',
        ]);

        $hostName = PortfolioSetting::where('key', 'hero_name')->value('value') ?: 'Muhammad Irfan Akbar, S.Tr.Kom.';
        $hostEmail = PortfolioSetting::where('key', 'contact_email')->value('value') ?: 'muhammad.irfnak@gmail.com';

        $startTime = '09:00';
        if (preg_match('/(\d{2}:\d{2})/', $validated['slot'], $m)) {
            $startTime = $m[1];
        }
        $startDt = Carbon::parse($validated['day'].' '.$startTime, 'Asia/Makassar');
        $endDt = (clone $startDt)->addMinutes((int) $validated['duration']);
        $uid = uniqid('mia-call-', true).'@irpanai.vercel.app';

        $ics = "BEGIN:VCALENDAR\r\n"
            ."VERSION:2.0\r\n"
            ."PRODID:-//MIA Portfolio//Call Booking//EN\r\n"
            ."METHOD:REQUEST\r\n"
            ."BEGIN:VEVENT\r\n"
            ."UID:{$uid}\r\n"
            .'DTSTAMP:'.gmdate('Ymd\THis\Z')."\r\n"
            .'DTSTART:'.$startDt->copy()->setTimezone('UTC')->format('Ymd\THis\Z')."\r\n"
            .'DTEND:'.$endDt->copy()->setTimezone('UTC')->format('Ymd\THis\Z')."\r\n"
            .'SUMMARY:Discovery Call — '.$hostName."\r\n"
            .'DESCRIPTION:Channel: '.$validated['channel'].' | Agenda: '.str_replace(["\r", "\n"], ' ', $validated['notes'])."\r\n"
            .'ORGANIZER;CN='.$hostName.':mailto:'.$hostEmail."\r\n"
            .'ATTENDEE;CN='.$validated['name'].':mailto:'.$validated['email']."\r\n"
            ."END:VEVENT\r\n"
            ."END:VCALENDAR\r\n";

        $inquiry = PortfolioInquiry::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'category' => 'Call Booking ('.$validated['channel'].', '.$validated['duration'].'m)',
            'message' => "Requested Date: {$validated['day']}\nTime Slot: {$validated['slot']}\nDuration: {$validated['duration']} min\nChannel: {$validated['channel']}\n\nAgenda:\n{$validated['notes']}",
            'status' => 'new',
        ]);

        if (! app()->runningUnitTests()) {
            $this->notifyViaTelegram($inquiry);
            $this->notifyViaEmail($inquiry);
        }

        try {
            Mail::to($validated['email'])->send(new BookingConfirmationMail(
                trim($validated['name']),
                $validated['day'],
                $validated['slot'],
                (int) $validated['duration'],
                $validated['channel'],
                $validated['notes'],
                $ics,
                (string) $hostName
            ));
        } catch (\Throwable $e) {
            Log::warning('Booking confirmation email failed: '.$e->getMessage());
        }

        return response()->json([
            'success' => true,
            'id' => $inquiry->id,
            'ics' => $ics,
            'message' => 'Call confirmed! Calendar invite (.ics) sent to '.$validated['email'],
        ]);
    }
}

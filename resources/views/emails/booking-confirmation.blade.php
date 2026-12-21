<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Call Booking Confirmation</title>
</head>
<body style="margin:0;padding:24px;background:#0a0a0a;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;color:#e4e4e7;">
    <div style="max-width:600px;margin:0 auto;background:#121212;border:1px solid #27272a;border-radius:16px;overflow:hidden;">
        <div style="padding:22px 26px;border-bottom:1px solid #27272a;background:linear-gradient(135deg,#064e3b,#121212);">
            <div style="font-family:monospace;font-size:11px;letter-spacing:2px;color:#34d399;text-transform:uppercase;margin-bottom:6px;">
                MIA // CALL BOOKING CONFIRMED
            </div>
            <h1 style="margin:0;font-size:20px;color:#ffffff;">Discovery Call Request Received</h1>
        </div>
        <div style="padding:26px;">
            <p style="margin:0 0 14px;font-size:14px;line-height:1.6;color:#d4d4d8;">
                Hi <strong>{{ $clientName }}</strong>, your call request has been logged. An <code>.ics</code> calendar invite is attached to this email so you can save it directly to Google or Apple Calendar.
            </p>
            <div style="background:#0a0a0a;border:1px solid #27272a;border-radius:12px;padding:16px;margin-bottom:18px;font-size:13px;line-height:1.7;">
                <div><strong style="color:#34d399;">Date:</strong> {{ $day }}</div>
                <div><strong style="color:#34d399;">Time Slot:</strong> {{ $slot }}</div>
                <div><strong style="color:#34d399;">Duration:</strong> {{ $duration }} Minutes</div>
                <div><strong style="color:#34d399;">Channel:</strong> {{ $channel }}</div>
                <div style="margin-top:8px;padding-top:8px;border-top:1px solid #27272a;">
                    <strong style="color:#34d399;">Agenda:</strong><br>
                    <span style="color:#a1a1aa;">{!! nl2br(e($agenda)) !!}</span>
                </div>
            </div>
            <p style="margin:0;font-size:13px;color:#a1a1aa;">
                Warm regards,<br>
                <strong style="color:#ffffff;">{{ $hostName }}</strong>
            </p>
        </div>
    </div>
</body>
</html>

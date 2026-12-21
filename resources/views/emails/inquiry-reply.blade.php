<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $replySubject }}</title>
</head>
<body style="margin:0;padding:24px;background:#0a0a0a;color:#e4e4e7;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;">
    <div style="max-width:600px;margin:0 auto;background:#121212;border:1px solid #27272a;border-radius:14px;overflow:hidden;">
        <div style="padding:20px 24px;border-bottom:1px solid #27272a;background:#0f1715;">
            <div style="font-family:monospace;font-size:11px;letter-spacing:2px;color:#10b981;text-transform:uppercase;">
                ARCH.01 // DIRECT RESPONSE
            </div>
            <h1 style="margin:8px 0 0;font-size:19px;color:#ffffff;">{{ $replySubject }}</h1>
        </div>
        <div style="padding:24px;">
            <p style="margin:0 0 14px;font-size:14px;color:#e4e4e7;">Hi <strong>{{ $inquiry->name }}</strong>,</p>
            <div style="white-space:pre-line;line-height:1.7;font-size:14px;color:#f4f4f5;margin-bottom:24px;">{{ $replyBody }}</div>

            <div style="padding:14px 16px;background:#0a0a0a;border-left:3px solid #10b981;border-radius:8px;margin-bottom:22px;">
                <div style="font-family:monospace;font-size:10px;color:#71717a;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:6px;">
                    Your Original Inquiry ({{ $inquiry->category ?: 'General' }})
                </div>
                <div style="white-space:pre-line;font-size:13px;line-height:1.55;color:#a1a1aa;">{{ $inquiry->message }}</div>
            </div>

            <div style="padding-top:16px;border-top:1px solid #27272a;font-size:13px;color:#a1a1aa;">
                <strong style="color:#ffffff;">{{ $senderName }}</strong><br>
                <span>Full-Stack Web Developer &amp; Software Engineer</span><br>
                <a href="{{ url('/') }}" style="color:#10b981;text-decoration:none;font-family:monospace;font-size:12px;">{{ url('/') }}</a>
            </div>
        </div>
    </div>
</body>
</html>

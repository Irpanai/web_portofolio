<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Portfolio Inquiry</title>
</head>
<body style="margin:0;padding:24px;background:#0a0a0a;color:#e4e4e7;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;">
    <div style="max-width:600px;margin:0 auto;background:#121212;border:1px solid #27272a;border-radius:14px;overflow:hidden;">
        <div style="padding:20px 24px;border-bottom:1px solid #27272a;background:#0f1715;">
            <div style="font-family:monospace;font-size:11px;letter-spacing:2px;color:#10b981;text-transform:uppercase;">
                TRANSMISSION // NEW INQUIRY
            </div>
            <h1 style="margin:8px 0 0;font-size:20px;color:#ffffff;">New Collaboration Message</h1>
        </div>
        <div style="padding:24px;">
            <table style="width:100%;border-collapse:collapse;font-size:14px;">
                <tr>
                    <td style="padding:8px 0;color:#a1a1aa;width:130px;">Name</td>
                    <td style="padding:8px 0;color:#ffffff;font-weight:600;">{{ $inquiry->name }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0;color:#a1a1aa;">Email</td>
                    <td style="padding:8px 0;color:#10b981;"><a href="mailto:{{ $inquiry->email }}" style="color:#10b981;text-decoration:none;">{{ $inquiry->email }}</a></td>
                </tr>
                <tr>
                    <td style="padding:8px 0;color:#a1a1aa;">Category</td>
                    <td style="padding:8px 0;color:#ffffff;">{{ $inquiry->category ?: 'General Consultation' }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0;color:#a1a1aa;">Received</td>
                    <td style="padding:8px 0;color:#a1a1aa;">{{ $inquiry->created_at?->format('d M Y, H:i') ?? now()->format('d M Y, H:i') }}</td>
                </tr>
            </table>
            <div style="margin-top:20px;padding:16px;background:#0a0a0a;border:1px solid #27272a;border-radius:10px;">
                <div style="font-family:monospace;font-size:10px;color:#71717a;text-transform:uppercase;letter-spacing:1.5px;margin-bottom:8px;">Message</div>
                <div style="white-space:pre-line;line-height:1.6;color:#e4e4e7;">{{ $inquiry->message }}</div>
            </div>
            <div style="margin-top:24px;text-align:center;">
                <a href="mailto:{{ $inquiry->email }}?subject=Re: {{ rawurlencode($inquiry->category ?: 'Portfolio Collaboration') }}" style="display:inline-block;padding:10px 20px;background:#10b981;color:#052e16;font-weight:700;font-size:13px;border-radius:8px;text-decoration:none;">
                    Reply via Email &rarr;
                </a>
            </div>
        </div>
    </div>
</body>
</html>

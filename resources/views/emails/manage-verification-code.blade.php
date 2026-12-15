<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Portfolio Verification Code</title>
</head>
<body style="margin:0;padding:32px 16px;background-color:#060918;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;color:#e2e8f0;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;margin:0 auto;background-color:#0d1224;border:1px solid rgba(255,255,255,0.1);border-radius:16px;overflow:hidden;">
        <tr>
            <td style="padding:32px;">
                <p style="margin:0 0 8px;font-size:12px;font-weight:700;letter-spacing:0.16em;text-transform:uppercase;color:#8b6eff;">
                    CodeCraft &bull; Portfolio Studio
                </p>
                <h1 style="margin:0 0 12px;font-size:22px;font-weight:700;color:#ffffff;">
                    Verify your Gmail to manage About &amp; Skills
                </h1>
                <p style="margin:0 0 24px;font-size:14px;line-height:1.6;color:#9ca3af;">
                    Use the 6-digit verification code below to unlock your portfolio management studio. This code expires in {{ $expiresInMinutes }} minutes.
                </p>
                <div style="margin:0 0 24px;padding:18px 24px;background-color:#060918;border:1px solid rgba(124,92,255,0.45);border-radius:12px;text-align:center;">
                    <span style="font-family:'JetBrains Mono',Consolas,monospace;font-size:32px;font-weight:700;letter-spacing:0.28em;color:#ffffff;">
                        {{ $code }}
                    </span>
                </div>
                <p style="margin:0;font-size:12px;line-height:1.5;color:#6b7280;">
                    If you did not request this code, you can safely ignore this email.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>

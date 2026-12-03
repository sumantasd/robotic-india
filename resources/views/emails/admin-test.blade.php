<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="margin:0;padding:0;background-color:#F7F8FA;font-family:Arial,Helvetica,sans-serif;color:#252B35;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="padding:24px 12px;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" role="presentation" style="max-width:600px;width:100%;background:#FFFFFF;border:1px solid #E2E6EE;border-radius:4px;overflow:hidden;">
                    <tr><td>@include('emails.partials.brand-header')</td></tr>
                    <tr>
                        <td style="padding:28px 24px;">
                            <p style="margin:0 0 8px;font-size:11px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;color:#D6A529;">SMTP Verification</p>
                            <h1 style="margin:0 0 12px;font-size:20px;color:#031C3D;">ROBOTIC INDIA Email Configuration Test</h1>
                            <p style="margin:0;font-size:14px;line-height:1.6;">
                                This test email confirms that your Laravel Mail configuration is working properly. Triggered by: <strong>{{ $triggeredBy }}</strong>.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#031C3D;padding:16px 24px;text-align:center;font-size:11px;color:#CBD5E1;">
                            &copy; {{ date('Y') }} ROBOTIC INDIA.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

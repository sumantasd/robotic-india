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
                            <p style="margin:0 0 8px;font-size:11px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;color:#D6A529;">New Website Enquiry</p>
                            <h1 style="margin:0 0 18px;font-size:20px;color:#031C3D;">{{ \App\Models\Enquiry::TYPES[$enquiry->enquiry_type] ?? 'Enquiry' }}</h1>

                            <table width="100%" cellpadding="8" cellspacing="0" role="presentation" style="border-collapse:collapse;font-size:13px;border:1px solid #E2E6EE;">
                                <tr style="background:#F7F8FA;"><td style="font-weight:bold;color:#062B59;width:36%;">Reference ID</td><td>{{ $enquiry->enquiry_code }}</td></tr>
                                <tr><td style="font-weight:bold;color:#062B59;">Customer Name</td><td>{{ $enquiry->customer_name }}</td></tr>
                                <tr style="background:#F7F8FA;"><td style="font-weight:bold;color:#062B59;">Contact Number</td><td>{{ $enquiry->phone }}</td></tr>
                                <tr><td style="font-weight:bold;color:#062B59;">Email</td><td>{{ $enquiry->email ?: 'Not provided' }}</td></tr>
                                <tr style="background:#F7F8FA;"><td style="font-weight:bold;color:#062B59;">Enquiry Type</td><td>{{ \App\Models\Enquiry::TYPES[$enquiry->enquiry_type] ?? $enquiry->enquiry_type }}</td></tr>
                                @if ($enquiry->product || $enquiry->product_reference)
                                    <tr><td style="font-weight:bold;color:#062B59;">Product</td><td>{{ $enquiry->product?->name ?? $enquiry->product_reference }}</td></tr>
                                @endif
                                @if ($enquiry->business_name)
                                    <tr style="background:#F7F8FA;"><td style="font-weight:bold;color:#062B59;">Business</td><td>{{ $enquiry->business_name }} ({{ $enquiry->business_type }})</td></tr>
                                @endif
                                <tr><td style="font-weight:bold;color:#062B59;">Submitted At</td><td>{{ $enquiry->created_at?->format('d M Y, h:i A') }}</td></tr>
                                <tr style="background:#F7F8FA;"><td style="font-weight:bold;color:#062B59;">Message</td><td>{{ $enquiry->message ?: '—' }}</td></tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#031C3D;padding:16px 24px;text-align:center;font-size:11px;color:#CBD5E1;">
                            &copy; {{ date('Y') }} ROBOTIC INDIA. Internal Enquiry Notification.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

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
                            <p style="margin:0 0 8px;font-size:11px;font-weight:bold;letter-spacing:2px;text-transform:uppercase;color:#D6A529;">Enquiry Confirmation</p>
                            <h1 style="margin:0 0 12px;font-size:20px;color:#031C3D;">Thank you, {{ $enquiry->customer_name }}!</h1>
                            <p style="margin:0 0 18px;font-size:14px;line-height:1.6;">
                                We have received your enquiry and our team will review it and respond shortly. Please keep your reference number for future correspondence.
                            </p>

                            <table width="100%" cellpadding="8" cellspacing="0" role="presentation" style="border-collapse:collapse;font-size:13px;border:1px solid #E2E6EE;">
                                <tr style="background:#F7F8FA;"><td style="font-weight:bold;color:#062B59;width:38%;">Enquiry Reference</td><td>{{ $enquiry->enquiry_code }}</td></tr>
                                <tr><td style="font-weight:bold;color:#062B59;">Customer Name</td><td>{{ $enquiry->customer_name }}</td></tr>
                                <tr style="background:#F7F8FA;"><td style="font-weight:bold;color:#062B59;">Contact Number</td><td>{{ $enquiry->phone }}</td></tr>
                                <tr><td style="font-weight:bold;color:#062B59;">Email</td><td>{{ $enquiry->email }}</td></tr>
                                <tr style="background:#F7F8FA;"><td style="font-weight:bold;color:#062B59;">Enquiry Type</td><td>{{ \App\Models\Enquiry::TYPES[$enquiry->enquiry_type] ?? $enquiry->enquiry_type }}</td></tr>
                                @if ($enquiry->product || $enquiry->product_reference)
                                    <tr><td style="font-weight:bold;color:#062B59;">Product Name</td><td>{{ $enquiry->product?->name ?? $enquiry->product_reference }}</td></tr>
                                @endif
                                <tr style="background:#F7F8FA;"><td style="font-weight:bold;color:#062B59;">Message</td><td>{{ $enquiry->message ?: '—' }}</td></tr>
                                <tr><td style="font-weight:bold;color:#062B59;">Submission Date</td><td>{{ $enquiry->created_at?->format('d M Y, h:i A') }}</td></tr>
                            </table>

                            <p style="margin:20px 0 0;font-size:13px;color:#475569;">
                                Need immediate assistance? Call us at <strong>{{ config('robotic.brand.phone') }}</strong> or email <strong>{{ config('robotic.brand.email') }}</strong>.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#031C3D;padding:16px 24px;text-align:center;font-size:11px;color:#CBD5E1;">
                            &copy; {{ date('Y') }} ROBOTIC INDIA. All Rights Reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>

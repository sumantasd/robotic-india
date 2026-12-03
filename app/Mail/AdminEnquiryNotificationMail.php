<?php

namespace App\Mail;

use App\Models\Enquiry;
use App\Models\WebsiteSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminEnquiryNotificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public readonly Enquiry $enquiry) {}

    public function envelope(): Envelope
    {
        $fromAddress = WebsiteSetting::getValue('email_from_address') ?: config('mail.from.address');
        $fromName = WebsiteSetting::getValue('email_from_name') ?: config('mail.from.name');
        $typeLabel = Enquiry::TYPES[$this->enquiry->enquiry_type] ?? 'Enquiry';

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            subject: "[ROBOTIC INDIA] New {$typeLabel} ({$this->enquiry->enquiry_code})",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-enquiry-notification',
        );
    }
}

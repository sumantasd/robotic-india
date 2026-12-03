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

class CustomerEnquiryAcknowledgementMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public readonly Enquiry $enquiry) {}

    public function envelope(): Envelope
    {
        $fromAddress = WebsiteSetting::getValue('email_from_address') ?: config('mail.from.address');
        $fromName = WebsiteSetting::getValue('email_from_name') ?: config('mail.from.name');

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            subject: "We Received Your Enquiry ({$this->enquiry->enquiry_code}) — ROBOTIC INDIA",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.customer-enquiry-acknowledgement',
        );
    }
}

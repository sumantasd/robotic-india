<?php

namespace App\Mail;

use App\Models\WebsiteSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminTestMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public readonly string $triggeredBy) {}

    public function envelope(): Envelope
    {
        $fromAddress = WebsiteSetting::getValue('email_from_address') ?: config('mail.from.address');
        $fromName = WebsiteSetting::getValue('email_from_name') ?: config('mail.from.name');

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            subject: 'SMTP Test Email — ROBOTIC INDIA Admin',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-test',
        );
    }
}

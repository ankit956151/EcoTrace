<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactInquiryMail extends Mailable
{
    use Queueable;

    /**
     * @param  array{name: string, email: string, phone: string|null, subject: string, message: string}  $inquiry
     */
    public function __construct(public readonly array $inquiry)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: $this->inquiry['email'],
            subject: '[EcoTrace] Contact inquiry: ' . $this->inquiry['subject'],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-inquiry',
        );
    }
}

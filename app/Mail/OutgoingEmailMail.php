<?php

namespace App\Mail;

use App\Models\Communication\Email;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OutgoingEmailMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Email $emailRecord)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->emailRecord->subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.outgoing',
        );
    }
}

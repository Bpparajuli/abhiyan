<?php

namespace App\Mail;

use App\Models\Crm\Quote;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuoteMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Quote $quote)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your Custom Travel Quote #' . $this->quote->quote_number . ' — ' . config('finance.company.name', 'Abhiyan Travel'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.quote',
        );
    }
}

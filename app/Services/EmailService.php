<?php

namespace App\Services;

use App\Models\Communication\Email;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    public function sendEmail(array $data): ?Email
    {
        // Save to sent folder first
        $email = Email::create([
            'subject' => $data['subject'],
            'body' => $data['body'],
            'from_email' => $data['from_email'] ?? auth()->user()->email,
            'from_name' => $data['from_name'] ?? auth()->user()->name,
            'to_email' => $data['to_email'],
            'to_name' => $data['to_name'] ?? null,
            'cc' => $data['cc'] ?? [],
            'bcc' => $data['bcc'] ?? [],
            'attachments' => $data['attachments'] ?? [],
            'folder' => 'sent',
            'sent_at' => now(),
            'created_by' => auth()->id(),
        ]);

        // Here you would integrate with actual mail sending
        // Mail::send([], [], function ($message) use ($data, $email) { ... });

        return $email;
    }

    public function saveIncomingEmail(array $data): Email
    {
        return Email::create([
            'subject' => $data['subject'],
            'body' => $data['body'],
            'from_email' => $data['from_email'],
            'from_name' => $data['from_name'] ?? null,
            'to_email' => $data['to_email'],
            'to_name' => $data['to_name'] ?? null,
            'cc' => $data['cc'] ?? [],
            'attachments' => $data['attachments'] ?? [],
            'folder' => 'inbox',
            'sent_at' => now(),
            'created_by' => auth()->id(),
        ]);
    }

    public function replyToEmail(Email $originalEmail, string $replyBody): Email
    {
        return Email::create([
            'subject' => 'Re: ' . $originalEmail->subject,
            'body' => $replyBody,
            'from_email' => auth()->user()->email,
            'from_name' => auth()->user()->name,
            'to_email' => $originalEmail->from_email,
            'to_name' => $originalEmail->from_name,
            'parent_id' => $originalEmail->id,
            'folder' => 'sent',
            'sent_at' => now(),
            'created_by' => auth()->id(),
        ]);
    }

    public function markAsRead(Email $email): void
    {
        $email->update(['is_read' => true]);
    }

    public function toggleStar(Email $email): void
    {
        $email->update(['is_starred' => !$email->is_starred]);
    }

    public function moveToTrash(Email $email): void
    {
        $email->update(['folder' => 'trash']);
    }
}

<?php

namespace App\Services;

use App\Mail\OutgoingEmailMail;
use App\Models\Communication\Email;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    public function sendEmail(array $data): Email
    {
        $cc = $this->cleanEmailList($data['cc'] ?? []);
        $bcc = $this->cleanEmailList($data['bcc'] ?? []);

        $email = Email::create([
            'subject' => $data['subject'],
            'body' => $data['body'],
            'from_email' => $data['from_email'] ?? auth()->user()?->email ?? config('mail.from.address'),
            'from_name' => $data['from_name'] ?? auth()->user()?->name ?? config('mail.from.name'),
            'to_email' => trim($data['to_email']),
            'to_name' => $data['to_name'] ?? null,
            'cc' => $cc,
            'bcc' => $bcc,
            'attachments' => $data['attachments'] ?? [],
            'folder' => 'sent',
            'sent_at' => now(),
            'created_by' => auth()->id(),
        ]);

        $pendingMail = Mail::to($email->to_email);
        if (!empty($cc)) {
            $pendingMail->cc($cc);
        }
        if (!empty($bcc)) {
            $pendingMail->bcc($bcc);
        }
        $pendingMail->send(new OutgoingEmailMail($email));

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
            'cc' => $this->cleanEmailList($data['cc'] ?? []),
            'attachments' => $data['attachments'] ?? [],
            'folder' => 'inbox',
            'sent_at' => now(),
            'created_by' => auth()->id(),
        ]);
    }

    public function replyToEmail(Email $originalEmail, string $replyBody): Email
    {
        $reply = Email::create([
            'subject' => str_starts_with($originalEmail->subject, 'Re: ')
                ? $originalEmail->subject
                : 'Re: ' . $originalEmail->subject,
            'body' => $replyBody,
            'from_email' => auth()->user()?->email ?? config('mail.from.address'),
            'from_name' => auth()->user()?->name ?? config('mail.from.name'),
            'to_email' => $originalEmail->from_email,
            'to_name' => $originalEmail->from_name,
            'parent_id' => $originalEmail->id,
            'folder' => 'sent',
            'sent_at' => now(),
            'created_by' => auth()->id(),
        ]);

        Mail::to($reply->to_email)->send(new OutgoingEmailMail($reply));

        return $reply;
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

    /**
     * @param  array<int, string>|string  $emails
     * @return array<int, string>
     */
    protected function cleanEmailList(array|string $emails): array
    {
        $list = is_string($emails) ? explode(',', $emails) : $emails;

        return array_values(array_filter(
            array_map('trim', $list),
            fn (string $address) => $address !== '' && filter_var($address, FILTER_VALIDATE_EMAIL) !== false
        ));
    }
}

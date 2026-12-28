<?php

namespace App\Http\Controllers\Admin\Communication;

use App\Http\Controllers\Controller;
use App\Models\Communication\Email;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class EmailController extends Controller
{
    protected EmailService $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->middleware('admin');
        $this->emailService = $emailService;
    }

    public function inbox()
    {
        $emails = Email::inbox()->orderByDesc('created_at')->paginate(20);
        $unreadCount = Email::unread()->count();

        return view('admin.communication.emails.inbox', compact('emails', 'unreadCount'));
    }

    public function sent()
    {
        $emails = Email::sent()->orderByDesc('created_at')->paginate(20);

        return view('admin.communication.emails.sent', compact('emails'));
    }

    public function compose()
    {
        return view('admin.communication.emails.compose');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'to_email' => 'required|email',
            'subject' => 'required|string|max:255',
            'body' => 'required|string',
            'cc' => 'nullable|string|max:1000',
            'bcc' => 'nullable|string|max:1000',
        ]);

        $cc = $this->parseAndValidateEmails($validated['cc'] ?? null, 'cc');
        $bcc = $this->parseAndValidateEmails($validated['bcc'] ?? null, 'bcc');

        $this->emailService->sendEmail([
            'subject' => $validated['subject'],
            'body' => $validated['body'],
            'to_email' => $validated['to_email'],
            'cc' => $cc,
            'bcc' => $bcc,
        ]);

        return redirect()->route('admin.emails.sent')
            ->with('success', 'Email sent successfully.');
    }

    public function show(Email $email)
    {
        if (!$email->is_read && $email->folder === 'inbox') {
            $this->emailService->markAsRead($email);
        }

        return view('admin.communication.emails.show', compact('email'));
    }

    public function reply(Request $request, Email $email)
    {
        $request->validate([
            'body' => 'required|string',
        ]);

        $this->emailService->replyToEmail($email, $request->body);

        return redirect()->route('admin.emails.inbox')
            ->with('success', 'Reply sent successfully.');
    }

    public function toggleStar(Email $email)
    {
        $this->emailService->toggleStar($email);

        return redirect()->back();
    }

    public function moveToTrash(Email $email)
    {
        $this->emailService->moveToTrash($email);

        return redirect()->route('admin.emails.inbox')
            ->with('success', 'Email moved to trash.');
    }

    /**
     * @return array<int, string>
     */
    protected function parseAndValidateEmails(?string $raw, string $field): array
    {
        if ($raw === null || trim($raw) === '') {
            return [];
        }

        $emails = array_values(array_filter(array_map('trim', explode(',', $raw))));
        foreach ($emails as $address) {
            if (filter_var($address, FILTER_VALIDATE_EMAIL) === false) {
                throw ValidationException::withMessages([
                    $field => "Invalid email address in {$field}: {$address}",
                ]);
            }
        }

        return $emails;
    }
}

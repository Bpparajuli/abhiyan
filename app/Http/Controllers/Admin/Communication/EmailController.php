<?php

namespace App\Http\Controllers\Admin\Communication;

use App\Http\Controllers\Controller;
use App\Models\Communication\Email;
use App\Services\EmailService;
use Illuminate\Http\Request;

class EmailController extends Controller
{
    protected $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->middleware('admin');
        $this->emailService = $emailService;
    }

    public function inbox()
    {
        $emails = Email::inbox()->orderBy('created_at', 'desc')->paginate(20);
        $unreadCount = Email::unread()->count();

        return view('admin.communication.emails.inbox', compact('emails', 'unreadCount'));
    }

    public function sent()
    {
        $emails = Email::sent()->orderBy('created_at', 'desc')->paginate(20);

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
            'cc' => 'nullable|string',
            'bcc' => 'nullable|string',
        ]);

        $data = [
            'subject' => $validated['subject'],
            'body' => $validated['body'],
            'to_email' => $validated['to_email'],
            'cc' => $request->cc ? explode(',', $request->cc) : [],
            'bcc' => $request->bcc ? explode(',', $request->bcc) : [],
        ];

        $this->emailService->sendEmail($data);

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
}

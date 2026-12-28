<?php

namespace App\Http\Controllers\Admin\Communication;

use App\Http\Controllers\Controller;
use App\Mail\ContactReplyMail;
use App\Models\Communication\ContactMessage;
use App\Models\Crm\CrmActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactMessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = ContactMessage::with('customer');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $messages = $query->orderByDesc('created_at')->paginate(20)->withQueryString();

        $row = ContactMessage::query()
            ->selectRaw("SUM(CASE WHEN status = 'unread' THEN 1 ELSE 0 END) as unread")
            ->selectRaw("SUM(CASE WHEN status = 'read' THEN 1 ELSE 0 END) as read_count")
            ->selectRaw("SUM(CASE WHEN status = 'replied' THEN 1 ELSE 0 END) as replied")
            ->first();

        $counts = [
            'unread' => (int) ($row->unread ?? 0),
            'read' => (int) ($row->read_count ?? 0),
            'replied' => (int) ($row->replied ?? 0),
        ];

        return view('admin.communication.contact-messages.index', compact('messages', 'counts'));
    }

    public function show(ContactMessage $contactMessage)
    {
        if ($contactMessage->status === 'unread') {
            $contactMessage->update(['status' => 'read']);
        }

        $contactMessage->load('customer', 'repliedBy');

        return view('admin.communication.contact-messages.show', compact('contactMessage'));
    }

    public function reply(Request $request, ContactMessage $contactMessage)
    {
        $request->validate([
            'reply_message' => 'required|string|max:5000',
        ]);

        Mail::to($contactMessage->email)->send(new ContactReplyMail($contactMessage, $request->reply_message));

        $contactMessage->update([
            'status' => 'replied',
            'reply_message' => $request->reply_message,
            'replied_by' => auth()->id(),
            'replied_at' => now(),
        ]);

        if ($contactMessage->customer) {
            $contactMessage->customer->update(['last_contacted_at' => now()]);
            CrmActivity::record(
                $contactMessage->customer,
                'email',
                'Replied to inquiry: ' . $contactMessage->subject,
                $request->reply_message
            );
        }

        return redirect()->route('admin.contact-messages.index')
            ->with('success', 'Reply sent successfully.');
    }

    public function destroy(ContactMessage $contactMessage)
    {
        $contactMessage->delete();

        return redirect()->route('admin.contact-messages.index')
            ->with('success', 'Message deleted successfully.');
    }
}

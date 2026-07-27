<?php

namespace App\Http\Controllers\Admin\Communication;

use App\Http\Controllers\Controller;
use App\Models\Communication\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = ContactMessage::query();
        
        if ($request->status) {
            $query->where('status', $request->status);
        }
        
        $messages = $query->orderBy('created_at', 'desc')->paginate(20);
        
        $counts = [
            'unread' => ContactMessage::where('status', 'unread')->count(),
            'read' => ContactMessage::where('status', 'read')->count(),
            'replied' => ContactMessage::where('status', 'replied')->count(),
        ];
        
        return view('admin.communication.contact-messages.index', compact('messages', 'counts'));
    }

    public function show(ContactMessage $contactMessage)
    {
        if ($contactMessage->status === 'unread') {
            $contactMessage->update(['status' => 'read']);
        }
        
        return view('admin.communication.contact-messages.show', compact('contactMessage'));
    }

    public function reply(Request $request, ContactMessage $contactMessage)
    {
        $request->validate([
            'reply_message' => 'required|string',
        ]);

        $contactMessage->update([
            'status' => 'replied',
            'reply_message' => $request->reply_message,
            'replied_by' => auth()->id(),
            'replied_at' => now(),
        ]);

        // Here you would send email reply
        // Mail::to($contactMessage->email)->send(new ContactReply($contactMessage, $request->reply_message));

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
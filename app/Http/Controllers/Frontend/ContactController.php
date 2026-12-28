<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Communication\ContactMessage;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\Customer;
use App\Models\Crm\Lead;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('frontend.contact.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
            'utm_source' => 'nullable|string|max:100',
            'utm_medium' => 'nullable|string|max:100',
            'utm_campaign' => 'nullable|string|max:100',
        ]);

        $customer = Customer::findOrCreateFromContact([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ], 'contact_form');

        $message = ContactMessage::create([
            'customer_id' => $customer->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'unread',
        ]);

        $lead = Lead::create([
            'customer_id' => $customer->id,
            'title' => $validated['subject'],
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'status' => 'new',
            'source' => 'contact_form',
            'utm_source' => $validated['utm_source'] ?? null,
            'utm_medium' => $validated['utm_medium'] ?? null,
            'utm_campaign' => $validated['utm_campaign'] ?? null,
            'notes' => $validated['message'],
            'metadata' => ['contact_message_id' => $message->id],
        ]);

        CrmActivity::record($lead, 'note', 'Lead captured from contact form', $validated['subject']);
        CrmActivity::record($customer, 'email', 'Submitted contact inquiry: ' . $validated['subject'], $validated['message']);

        app(\App\Services\AutomationService::class)->dispatch('lead.created', [
            'subject' => $lead,
            'lead_id' => $lead->id,
            'customer_id' => $customer->id,
            'source' => 'contact_form',
        ]);

        return redirect()->back()->with('success', 'Thank you for your message. We will get back to you soon!');
    }
}

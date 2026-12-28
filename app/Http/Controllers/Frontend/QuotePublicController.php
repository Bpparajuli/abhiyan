<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\QuoteStatus;
use App\Http\Controllers\Controller;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\Quote;
use Illuminate\Http\Request;

class QuotePublicController extends Controller
{
    public function show(string $token)
    {
        $quote = Quote::where('share_token', $token)->firstOrFail();

        if ($quote->status === QuoteStatus::Sent->value && !$quote->viewed_at) {
            $quote->update([
                'status' => QuoteStatus::Viewed->value,
                'viewed_at' => now(),
            ]);
            CrmActivity::record($quote, 'note', 'Quote viewed by customer');
        }

        return view('frontend.quotes.show', compact('quote'));
    }

    public function accept(string $token)
    {
        $quote = Quote::where('share_token', $token)->firstOrFail();

        if ($quote->isExpired()) {
            return back()->with('error', 'This quote has expired. Please request an updated quote.');
        }

        if ($quote->status !== QuoteStatus::Converted->value && $quote->status !== QuoteStatus::Accepted->value) {
            $quote->update([
                'status' => QuoteStatus::Accepted->value,
                'accepted_at' => now(),
            ]);
            CrmActivity::record($quote, 'status_change', 'Quote accepted by customer via share link');
        }

        return back()->with('success', 'Thank you! Your quote has been accepted. Our team will confirm your booking shortly.');
    }

    public function reject(Request $request, string $token)
    {
        $quote = Quote::where('share_token', $token)->firstOrFail();

        $request->validate([
            'reason' => 'nullable|string|max:1000',
        ]);

        if (!in_array($quote->status, [QuoteStatus::Converted->value, QuoteStatus::Accepted->value], true)) {
            $quote->update(['status' => QuoteStatus::Rejected->value]);
            CrmActivity::record($quote, 'status_change', 'Quote declined by customer', $request->input('reason'));
        }

        return back()->with('success', 'Thank you for letting us know. We have notified our team.');
    }
}

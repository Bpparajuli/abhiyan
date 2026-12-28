<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cms\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|max:255',
            'name' => 'nullable|string|max:255',
            'source' => 'nullable|string|max:50',
        ]);

        $subscriber = NewsletterSubscriber::updateOrCreate(
            ['email' => strtolower(trim($validated['email']))],
            [
                'name' => $validated['name'] ?? null,
                'status' => 'subscribed',
                'source' => $validated['source'] ?? 'website',
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
            ]
        );

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'email' => $subscriber->email]);
        }

        return back()->with('success', 'You have been subscribed to our travel updates!');
    }

    public function unsubscribe(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $subscriber = NewsletterSubscriber::where('email', strtolower(trim($request->email)))->first();
        if ($subscriber) {
            $subscriber->update(['status' => 'unsubscribed', 'unsubscribed_at' => now()]);
        }

        return back()->with('success', 'You have been unsubscribed.');
    }
}

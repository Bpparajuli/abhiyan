<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Content\Photo;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\Customer;
use App\Models\Crm\Lead;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function index(Request $request)
    {
        $query = Photo::active();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $photos = $query->latest()->paginate(24)->withQueryString();
        $categories = Photo::getCategories();

        return view('frontend.photos.index', compact('photos', 'categories'));
    }

    public function show($id)
    {
        $photo = Photo::active()->findOrFail($id);

        return view('frontend.photos.show', compact('photo'));
    }

    public function inquiry(Request $request, $id)
    {
        $photo = Photo::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'message' => 'required|string|max:3000',
        ]);

        $customer = Customer::findOrCreateFromContact($validated, 'photo_inquiry');

        $lead = Lead::create([
            'customer_id' => $customer->id,
            'title' => 'Photo Inquiry: ' . ($photo->title ?? 'Photo #' . $photo->id),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'status' => 'new',
            'source' => 'photo_inquiry',
            'notes' => $validated['message'],
            'metadata' => ['photo_id' => $photo->id],
        ]);

        CrmActivity::record($lead, 'note', 'Lead captured from photo inquiry', $validated['message']);

        return redirect()->back()->with('success', 'Inquiry sent! We will contact you shortly.');
    }
}

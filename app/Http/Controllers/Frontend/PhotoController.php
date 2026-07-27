<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Content\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PhotoController extends Controller
{
    public function index(Request $request)
    {
        $query = Photo::active();

        if ($request->category) {
            $query->where('category', $request->category);
        }

        $photos = $query->latest()->paginate(24);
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

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // Send email to admin (simplified - you can expand this)
        // Mail::to('admin@abhiyan.com')->send(new PhotoInquiry($photo, $request));

        return redirect()->back()->with('success', 'Inquiry sent! We will contact you shortly.');
    }
}

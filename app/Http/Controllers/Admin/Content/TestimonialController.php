<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TestimonialRequest;
use App\Models\Content\Testimonial;
use App\Services\MediaLibraryService;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $query = Testimonial::with(['booking', 'package']);

        if ($request->filter == 'pending') {
            $query->where('is_approved', false);
        } elseif ($request->filter == 'approved') {
            $query->where('is_approved', true);
        }

        $testimonials = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.content.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.content.testimonials.create');
    }

    public function store(TestimonialRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('customer_photo')) {
            $data['customer_photo'] = $request->file('customer_photo')->store('testimonials', 'public');
        } elseif ($selected = app(MediaLibraryService::class)->resolveToPublicPath($request->input('customer_photo_selected'))) {
            $data['customer_photo'] = $selected;
        }
        unset($data['customer_photo_selected']);

        $data['is_approved'] = $request->has('is_approved');
        $data['is_featured'] = $request->has('is_featured');

        if ($data['is_approved']) {
            $data['approved_by'] = auth()->id();
            $data['approved_at'] = now();
        }

        Testimonial::create($data);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial added successfully.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.content.testimonials.edit', compact('testimonial'));
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial)
    {
        $data = $request->validated();

        if ($request->hasFile('customer_photo')) {
            app(MediaLibraryService::class)->safeDeletePublicFile($testimonial->customer_photo);
            $data['customer_photo'] = $request->file('customer_photo')->store('testimonials', 'public');
        } elseif ($selected = app(MediaLibraryService::class)->resolveToPublicPath($request->input('customer_photo_selected'))) {
            app(MediaLibraryService::class)->safeDeletePublicFile($testimonial->customer_photo);
            $data['customer_photo'] = $selected;
        }
        unset($data['customer_photo_selected']);

        $data['is_approved'] = $request->has('is_approved');
        $data['is_featured'] = $request->has('is_featured');

        if ($data['is_approved'] && !$testimonial->is_approved) {
            $data['approved_by'] = auth()->id();
            $data['approved_at'] = now();
        }

        $testimonial->update($data);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial updated successfully.');
    }

    public function destroy(Testimonial $testimonial)
    {
        app(MediaLibraryService::class)->safeDeletePublicFile($testimonial->customer_photo);
        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial deleted successfully.');
    }

    public function approve(Testimonial $testimonial)
    {
        $testimonial->update([
            'is_approved' => true,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Testimonial approved.');
    }
}

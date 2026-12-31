<?php

namespace App\Http\Controllers\Admin\Travel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HotelRequest;
use App\Models\Travel\Hotel;
use App\Services\MediaLibraryService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HotelController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $hotels = Hotel::with('creator')
            ->withTrashed()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.travel.hotels.index', compact('hotels'));
    }

    public function create()
    {
        return view('admin.travel.hotels.create');
    }

    public function store(HotelRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')
                ->store('hotels', 'public');
        } elseif ($selected = app(MediaLibraryService::class)->resolveToPublicPath($request->input('featured_image_selected'))) {
            $data['featured_image'] = $selected;
        }
        unset($data['featured_image_selected']);

        $data['amenities'] = $request->amenities ?? [];
        $data['room_types'] = $request->room_types ? json_decode($request->room_types, true) : [];
        $data['created_by'] = auth()->id();
        $data['is_active'] = $request->has('is_active');
        $data['is_featured'] = $request->has('is_featured');

        Hotel::create($data);

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hotel created successfully.');
    }

    public function edit(Hotel $hotel)
    {
        return view('admin.travel.hotels.edit', compact('hotel'));
    }

    public function update(HotelRequest $request, Hotel $hotel)
    {
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            app(MediaLibraryService::class)->safeDeletePublicFile($hotel->featured_image);
            $data['featured_image'] = $request->file('featured_image')
                ->store('hotels', 'public');
        } elseif ($selected = app(MediaLibraryService::class)->resolveToPublicPath($request->input('featured_image_selected'))) {
            app(MediaLibraryService::class)->safeDeletePublicFile($hotel->featured_image);
            $data['featured_image'] = $selected;
        }
        unset($data['featured_image_selected']);

        $data['amenities'] = $request->amenities ?? [];
        $data['room_types'] = $request->room_types ? json_decode($request->room_types, true) : [];
        $data['updated_by'] = auth()->id();
        $data['is_active'] = $request->has('is_active');
        $data['is_featured'] = $request->has('is_featured');

        $hotel->update($data);

        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hotel updated successfully.');
    }

    public function destroy(Hotel $hotel)
    {
        $hotel->delete();
        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hotel moved to trash.');
    }

    public function restore($id)
    {
        $hotel = Hotel::withTrashed()->findOrFail($id);
        $hotel->restore();
        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hotel restored successfully.');
    }

    public function forceDelete($id)
    {
        $hotel = Hotel::withTrashed()->findOrFail($id);
        app(MediaLibraryService::class)->safeDeletePublicFile($hotel->featured_image);
        $hotel->forceDelete();
        return redirect()->route('admin.hotels.index')
            ->with('success', 'Hotel permanently deleted.');
    }
}

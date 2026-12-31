<?php

namespace App\Http\Controllers\Admin\Travel;

use App\Http\Controllers\Controller;
use App\Models\Travel\Rental;
use App\Services\MediaLibraryService;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\RentalRequest;

class RentalController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = Rental::with('creator')->withTrashed();

        if ($request->type) {
            $query->byType($request->type);
        }

        $rentals = $query->orderBy('created_at', 'desc')->paginate(15);
        $types = ['car', 'bike', 'scooter', 'bicycle', 'equipment'];

        return view('admin.travel.rentals.index', compact('rentals', 'types'));
    }

    public function create()
    {
        return view('admin.travel.rentals.create');
    }

    public function store(RentalRequest $request)
    {
        $data = $request->validated();

        $mediaService = app(MediaLibraryService::class);
        $images = [];
        foreach ((array) $request->input('images_selected', []) as $sel) {
            if ($resolved = $mediaService->resolveToPublicPath($sel)) {
                $images[] = $resolved;
            }
        }
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $images[] = $image->store('rentals', 'public');
            }
        }
        if (!empty($images)) {
            $data['images'] = array_values(array_unique($images));
        }

        $data['features'] = $request->features ?? [];
        $data['created_by'] = auth()->id();
        $data['is_available'] = $request->has('is_available');
        $data['is_featured'] = $request->has('is_featured');

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('rentals', 'public');
        } elseif ($selected = $mediaService->resolveToPublicPath($request->input('featured_image_selected'))) {
            $data['featured_image'] = $selected;
        }
        unset($data['featured_image_selected'], $data['images_selected']);

        Rental::create($data);

        return redirect()->route('admin.rentals.index')
            ->with('success', 'Rental created successfully.');
    }

    public function edit(Rental $rental)
    {
        return view('admin.travel.rentals.edit', compact('rental'));
    }

    public function update(RentalRequest $request, Rental $rental)
    {
        $data = $request->validated();

        $mediaService = app(MediaLibraryService::class);
        $selectedImages = array_values(array_filter(array_map(
            fn ($sel) => $mediaService->resolveToPublicPath($sel),
            (array) $request->input('images_selected', [])
        )));
        if ($request->hasFile('images') || !empty($selectedImages)) {
            $images = $rental->images ?? [];
            foreach ($selectedImages as $p) {
                $images[] = $p;
            }
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $images[] = $image->store('rentals', 'public');
                }
            }
            $data['images'] = array_values(array_unique($images));
        }

        $data['features'] = $request->features ?? [];
        $data['updated_by'] = auth()->id();
        $data['is_available'] = $request->has('is_available');
        $data['is_featured'] = $request->has('is_featured');

        if ($request->hasFile('featured_image')) {
            $mediaService->safeDeletePublicFile($rental->featured_image);
            $data['featured_image'] = $request->file('featured_image')->store('rentals', 'public');
        } elseif ($selected = $mediaService->resolveToPublicPath($request->input('featured_image_selected'))) {
            $mediaService->safeDeletePublicFile($rental->featured_image);
            $data['featured_image'] = $selected;
        }

        if ($rental->featured_image && !$request->hasFile('featured_image') && !$request->filled('featured_image_selected') && $request->remove_featured_image) {
            $mediaService->safeDeletePublicFile($rental->featured_image);
            $data['featured_image'] = null;
        }
        unset($data['featured_image_selected'], $data['images_selected']);

        $rental->update($data);

        return redirect()->route('admin.rentals.index')
            ->with('success', 'Rental updated successfully.');
    }

    public function destroy(Rental $rental)
    {
        $rental->delete();
        return redirect()->route('admin.rentals.index')
            ->with('success', 'Rental moved to trash.');
    }

    public function restore($id)
    {
        $rental = Rental::withTrashed()->findOrFail($id);
        $rental->restore();
        return redirect()->route('admin.rentals.index')
            ->with('success', 'Rental restored successfully.');
    }

    public function forceDelete($id)
    {
        $rental = Rental::withTrashed()->findOrFail($id);
        $mediaService = app(MediaLibraryService::class);
        $mediaService->safeDeletePublicFile($rental->featured_image);
        foreach ($rental->images ?? [] as $image) {
            $mediaService->safeDeletePublicFile($image);
        }
        $rental->forceDelete();
        return redirect()->route('admin.rentals.index')
            ->with('success', 'Rental permanently deleted.');
    }
}

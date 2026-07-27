<?php

namespace App\Http\Controllers\Admin\Travel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PackageRequest;
use App\Models\Travel\Package;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with('creator')
            ->withTrashed()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.travel.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.travel.packages.create');
    }

    public function store(PackageRequest $request)
    {
        $data = $request->validated();

        // Handle featured image
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')
                ->store('packages', 'public');
        }

        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            $gallery = [];
            foreach ($request->file('gallery_images') as $image) {
                $gallery[] = $image->store('packages/gallery', 'public');
            }
            $data['gallery_images'] = $gallery;
        }

        // Handle JSON fields
        $data['itinerary'] = $request->itinerary ? json_decode($request->itinerary, true) : [];
        $data['inclusions'] = $request->inclusions ? array_filter(explode("\n", $request->inclusions)) : [];
        $data['exclusions'] = $request->exclusions ? array_filter(explode("\n", $request->exclusions)) : [];
        $data['best_season'] = $request->best_season ?? [];
        $data['created_by'] = auth()->id();

        // Set defaults
        $data['is_featured'] = $request->has('is_featured');
        $data['is_active'] = $request->has('is_active');
        $data['duration_nights'] = $request->duration_days - 1;

        Package::create($data);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package created successfully.');
    }

    public function show(Package $package)
    {
        return view('admin.travel.packages.show', compact('package'));
    }

    public function edit(Package $package)
    {
        return view('admin.travel.packages.edit', compact('package'));
    }

    public function update(PackageRequest $request, Package $package)
    {
        $data = $request->validated();

        // Handle featured image
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($package->featured_image) {
                Storage::disk('public')->delete($package->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')
                ->store('packages', 'public');
        }

        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            // Delete old gallery
            if ($package->gallery_images) {
                foreach ($package->gallery_images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            $gallery = [];
            foreach ($request->file('gallery_images') as $image) {
                $gallery[] = $image->store('packages/gallery', 'public');
            }
            $data['gallery_images'] = $gallery;
        }

        // Handle JSON fields
        $data['itinerary'] = $request->itinerary ? json_decode($request->itinerary, true) : [];
        $data['inclusions'] = $request->inclusions ? array_filter(explode("\n", $request->inclusions)) : [];
        $data['exclusions'] = $request->exclusions ? array_filter(explode("\n", $request->exclusions)) : [];
        $data['best_season'] = $request->best_season ?? [];
        $data['updated_by'] = auth()->id();

        // Set defaults
        $data['is_featured'] = $request->has('is_featured');
        $data['is_active'] = $request->has('is_active');
        $data['duration_nights'] = $request->duration_days - 1;

        $package->update($data);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package updated successfully.');
    }

    public function destroy(Package $package)
    {
        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package moved to trash.');
    }

    public function restore($id)
    {
        $package = Package::withTrashed()->findOrFail($id);
        $package->restore();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package restored successfully.');
    }

    public function forceDelete($id)
    {
        $package = Package::withTrashed()->findOrFail($id);

        // Delete images
        if ($package->featured_image) {
            Storage::disk('public')->delete($package->featured_image);
        }
        if ($package->gallery_images) {
            foreach ($package->gallery_images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $package->forceDelete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package permanently deleted.');
    }
}

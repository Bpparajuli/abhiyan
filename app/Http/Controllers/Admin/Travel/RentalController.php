<?php

namespace App\Http\Controllers\Admin\Travel;

use App\Http\Controllers\Controller;
use App\Models\Travel\Rental;
use Illuminate\Support\Facades\Storage;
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

        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $images[] = $image->store('rentals', 'public');
            }
            $data['images'] = $images;
        }

        $data['features'] = $request->features ?? [];
        $data['created_by'] = auth()->id();
        $data['is_available'] = $request->has('is_available');
        $data['is_featured'] = $request->has('is_featured');

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('rentals', 'public');
        }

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

        if ($request->hasFile('images')) {
            // Delete old images
            if ($rental->images) {
                foreach ($rental->images as $oldImage) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
            $images = [];
            foreach ($request->file('images') as $image) {
                $images[] = $image->store('rentals', 'public');
            }
            $data['images'] = $images;
        }

        $data['features'] = $request->features ?? [];
        $data['updated_by'] = auth()->id();
        $data['is_available'] = $request->has('is_available');
        $data['is_featured'] = $request->has('is_featured');

        if ($request->hasFile('featured_image')) {
            if ($rental->featured_image) {
                Storage::disk('public')->delete($rental->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')->store('rentals', 'public');
        }

        if ($rental->featured_image && !$request->hasFile('featured_image') && $request->remove_featured_image) {
            Storage::disk('public')->delete($rental->featured_image);
            $data['featured_image'] = null;
        }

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
        if ($rental->images) {
            foreach ($rental->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }
        $rental->forceDelete();
        return redirect()->route('admin.rentals.index')
            ->with('success', 'Rental permanently deleted.');
    }
}

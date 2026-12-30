<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Travel\Destination;
use App\Models\Travel\Package;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::active()
            ->with(['children' => fn ($q) => $q->active()->orderBy('display_order')->orderBy('name')])
            ->orderBy('display_order')
            ->orderBy('name');

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('short_description', 'like', "%{$term}%")
                    ->orWhere('full_description', 'like', "%{$term}%");
            });
        } else {
            $query->whereNull('parent_id');
        }

        if ($request->filled('classification')) {
            $query->where('classification', $request->input('classification'));
        }

        $destinations = $query->get();

        $featured = Destination::active()
            ->featured()
            ->orderBy('display_order')
            ->limit(8)
            ->get();

        if ($featured->isEmpty()) {
            $featured = Destination::active()->orderBy('display_order')->limit(6)->get();
        }

        $classifications = Destination::active()
            ->whereNotNull('classification')
            ->where('classification', '!=', '')
            ->distinct()
            ->orderBy('classification')
            ->pluck('classification');

        return view('frontend.destinations.index', compact('destinations', 'featured', 'classifications'));
    }

    public function show($slug)
    {
        $destination = Destination::where('slug', $slug)->active()->firstOrFail();

        $children = $destination->children()->active()->orderBy('display_order')->orderBy('name')->get();
        $parent = $destination->parent;

        $ids = array_merge([$destination->id], $destination->descendantIds());

        $packages = Package::active()
            ->whereHas('destinations', fn ($query) => $query->whereIn('destinations.id', $ids))
            ->latest()
            ->paginate(12);

        if ($packages->isEmpty()) {
            $packages = Package::active()
                ->where('destination', $destination->name)
                ->latest()
                ->paginate(12);
        }

        $otherDestinations = Destination::active()
            ->where('id', '!=', $destination->id)
            ->orderBy('display_order')
            ->limit(8)
            ->get();

        return view('frontend.destinations.show', compact('destination', 'children', 'parent', 'packages', 'otherDestinations'));
    }
}

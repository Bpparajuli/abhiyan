<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Travel\Destination;
use App\Models\Travel\Package;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::active()
            ->whereNull('parent_id')
            ->with(['children' => fn ($query) => $query->active()->orderBy('display_order')->orderBy('name')])
            ->orderBy('display_order')
            ->orderBy('name')
            ->get();

        $featured = Destination::active()
            ->featured()
            ->orderBy('display_order')
            ->limit(8)
            ->get();

        return view('frontend.destinations.index', compact('destinations', 'featured'));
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

        return view('frontend.destinations.show', compact('destination', 'children', 'parent', 'packages'));
    }
}

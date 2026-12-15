<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Travel\Destination;
use App\Models\Travel\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $query = Package::active()->with('destinations');

        if ($request->filled('destination')) {
            $destination = Destination::where('slug', $request->destination)
                ->orWhere('name', $request->destination)
                ->first();

            if ($destination) {
                $ids = array_merge([$destination->id], $destination->descendantIds());
                $query->whereHas('destinations', fn ($q) => $q->whereIn('destinations.id', $ids));
            } else {
                $query->where('destination', 'like', "%{$request->destination}%");
            }
        }

        if ($request->filled('classification')) {
            $query->whereHas('destinations', fn ($q) => $q->where('classification', $request->classification));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('min_price')) {
            $query->where(function ($q) use ($request) {
                $q->where('price', '>=', $request->min_price)
                    ->orWhere('discount_price', '>=', $request->min_price);
            });
        }

        if ($request->filled('max_price')) {
            $query->where(function ($q) use ($request) {
                $q->where('price', '<=', $request->max_price)
                    ->orWhere('discount_price', '<=', $request->max_price);
            });
        }

        if ($request->filled('duration')) {
            $query->where('duration_days', '<=', $request->duration);
        }

        if ($request->filled('travelers')) {
            $travelers = (int) $request->input('travelers');
            $query->where(function ($q) use ($travelers) {
                $q->whereNull('max_group_size')
                    ->orWhere('max_group_size', '>=', $travelers);
            });
        }

        if ($request->filled('difficulty')) {
            $query->where('difficulty_level', $request->difficulty);
        }

        $packages = $query->latest()->paginate(12)->withQueryString();
        $destinationOptions = Destination::treeOptions();
        $categories = Package::active()->whereNotNull('category')->distinct()->pluck('category');

        return view('frontend.packages.index', compact('packages', 'destinationOptions', 'categories'));
    }

    public function show($slug)
    {
        $package = Package::where('slug', $slug)->active()->with('destinations')->firstOrFail();

        $destinationIds = $package->destinations->pluck('id');

        $relatedPackages = Package::active()
            ->where('id', '!=', $package->id)
            ->when($destinationIds->count() > 0, function ($query) use ($destinationIds) {
                $query->whereHas('destinations', fn ($q) => $q->whereIn('destinations.id', $destinationIds));
            }, function ($query) use ($package) {
                $query->where('destination', $package->destination);
            })
            ->limit(3)
            ->get();

        return view('frontend.packages.show', compact('package', 'relatedPackages'));
    }
}

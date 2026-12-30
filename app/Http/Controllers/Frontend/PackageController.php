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

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('destination', 'like', "%{$term}%")
                    ->orWhere('short_description', 'like', "%{$term}%")
                    ->orWhere('category', 'like', "%{$term}%");
            });
        }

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

        match ($request->input('sort')) {
            'price_asc' => $query->orderByRaw('COALESCE(discount_price, price) ASC'),
            'price_desc' => $query->orderByRaw('COALESCE(discount_price, price) DESC'),
            'duration_asc' => $query->orderBy('duration_days', 'asc'),
            default => $query->latest(),
        };

        $packages = $query->paginate(12)->withQueryString();
        $featuredPackages = Package::active()->featured()->with('destinations')->latest()->limit(8)->get();
        if ($featuredPackages->isEmpty()) {
            $featuredPackages = Package::active()->with('destinations')->latest()->limit(6)->get();
        }
        $destinationOptions = Destination::treeOptions();
        $categories = Package::active()->whereNotNull('category')->where('category', '!=', '')->distinct()->orderBy('category')->pluck('category');
        $difficulties = Package::active()->whereNotNull('difficulty_level')->where('difficulty_level', '!=', '')->distinct()->orderBy('difficulty_level')->pluck('difficulty_level');

        return view('frontend.packages.index', compact(
            'packages',
            'featuredPackages',
            'destinationOptions',
            'categories',
            'difficulties'
        ));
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
            ->limit(6)
            ->get();

        if ($relatedPackages->isEmpty()) {
            $relatedPackages = Package::active()->where('id', '!=', $package->id)->latest()->limit(6)->get();
        }

        return view('frontend.packages.show', compact('package', 'relatedPackages'));
    }
}

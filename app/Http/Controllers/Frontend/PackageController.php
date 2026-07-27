<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Travel\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $query = Package::active();

        if ($request->destination) {
            $query->where('destination', 'like', "%{$request->destination}%");
        }

        if ($request->min_price) {
            $query->where(function ($q) use ($request) {
                $q->where('price', '>=', $request->min_price)
                    ->orWhere('discount_price', '>=', $request->min_price);
            });
        }

        if ($request->max_price) {
            $query->where(function ($q) use ($request) {
                $q->where('price', '<=', $request->max_price)
                    ->orWhere('discount_price', '<=', $request->max_price);
            });
        }

        if ($request->duration) {
            $query->where('duration_days', '<=', $request->duration);
        }

        $packages = $query->latest()->paginate(12);
        $destinations = Package::active()->distinct()->pluck('destination');

        return view('frontend.packages.index', compact('packages', 'destinations'));
    }

    public function show($slug)
    {
        $package = Package::where('slug', $slug)->active()->firstOrFail();

        $relatedPackages = Package::active()
            ->where('destination', $package->destination)
            ->where('id', '!=', $package->id)
            ->limit(3)
            ->get();

        return view('frontend.packages.show', compact('package', 'relatedPackages'));
    }
}

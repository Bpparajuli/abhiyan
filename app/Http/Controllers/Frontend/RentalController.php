<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Travel\Rental;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $query = Rental::available();

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('brand', 'like', "%{$term}%")
                    ->orWhere('model', 'like', "%{$term}%")
                    ->orWhere('location', 'like', "%{$term}%");
            });
        }

        if ($request->filled('type')) {
            $query->byType($request->type);
        }

        if ($request->filled('location')) {
            $query->byLocation($request->location);
        }

        if ($request->filled('max_price')) {
            $query->where('price_per_day', '<=', (float) $request->max_price);
        }

        match ($request->input('sort')) {
            'price_asc' => $query->orderBy('price_per_day', 'asc'),
            'price_desc' => $query->orderBy('price_per_day', 'desc'),
            default => $query->latest(),
        };

        $rentals = $query->paginate(12)->withQueryString();
        $featuredRentals = Rental::available()->featured()->latest()->limit(8)->get();
        if ($featuredRentals->isEmpty()) {
            $featuredRentals = Rental::available()->latest()->limit(6)->get();
        }
        $types = ['car', 'bike', 'scooter', 'bicycle', 'equipment'];
        $locations = Rental::available()->whereNotNull('location')->where('location', '!=', '')->distinct()->orderBy('location')->pluck('location');

        return view('frontend.rentals.index', compact('rentals', 'featuredRentals', 'types', 'locations'));
    }

    public function show($id)
    {
        $rental = Rental::available()->findOrFail($id);
        $relatedRentals = Rental::available()
            ->where('id', '!=', $rental->id)
            ->when($rental->type, fn ($q) => $q->where('type', $rental->type))
            ->limit(6)
            ->get();

        if ($relatedRentals->isEmpty()) {
            $relatedRentals = Rental::available()->where('id', '!=', $rental->id)->latest()->limit(6)->get();
        }

        return view('frontend.rentals.show', compact('rental', 'relatedRentals'));
    }
}

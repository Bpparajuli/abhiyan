<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Travel\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index(Request $request)
    {
        $query = Hotel::active();

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('city', 'like', "%{$term}%")
                    ->orWhere('country', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        if ($request->filled('city')) {
            $query->byCity($request->city);
        }

        if ($request->filled('star')) {
            $query->byStar((int) $request->star);
        }

        if ($request->filled('max_price')) {
            $query->where('base_price_per_night', '<=', (float) $request->max_price);
        }

        match ($request->input('sort')) {
            'price_asc' => $query->orderBy('base_price_per_night', 'asc'),
            'price_desc' => $query->orderBy('base_price_per_night', 'desc'),
            'star_desc' => $query->orderBy('star_rating', 'desc'),
            default => $query->latest(),
        };

        $hotels = $query->paginate(12)->withQueryString();
        $featuredHotels = Hotel::active()->featured()->latest()->limit(8)->get();
        if ($featuredHotels->isEmpty()) {
            $featuredHotels = Hotel::active()->orderBy('star_rating', 'desc')->limit(6)->get();
        }
        $cities = Hotel::active()->whereNotNull('city')->where('city', '!=', '')->distinct()->orderBy('city')->pluck('city');

        return view('frontend.hotels.index', compact('hotels', 'featuredHotels', 'cities'));
    }

    public function show($slug)
    {
        $hotel = Hotel::where('slug', $slug)->active()->firstOrFail();

        $nearbyHotels = Hotel::active()
            ->where('city', $hotel->city)
            ->where('id', '!=', $hotel->id)
            ->limit(6)
            ->get();

        if ($nearbyHotels->isEmpty()) {
            $nearbyHotels = Hotel::active()->where('id', '!=', $hotel->id)->latest()->limit(6)->get();
        }

        return view('frontend.hotels.show', compact('hotel', 'nearbyHotels'));
    }
}

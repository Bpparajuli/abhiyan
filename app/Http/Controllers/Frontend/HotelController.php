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

        if ($request->city) {
            $query->byCity($request->city);
        }

        if ($request->star) {
            $query->byStar($request->star);
        }

        $hotels = $query->latest()->paginate(12);
        $cities = Hotel::active()->distinct()->pluck('city');

        return view('frontend.hotels.index', compact('hotels', 'cities'));
    }

    public function show($slug)
    {
        $hotel = Hotel::where('slug', $slug)->active()->firstOrFail();

        $nearbyHotels = Hotel::active()
            ->where('city', $hotel->city)
            ->where('id', '!=', $hotel->id)
            ->limit(3)
            ->get();

        return view('frontend.hotels.show', compact('hotel', 'nearbyHotels'));
    }
}

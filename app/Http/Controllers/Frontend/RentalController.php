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

        if ($request->type) {
            $query->byType($request->type);
        }

        if ($request->location) {
            $query->byLocation($request->location);
        }

        $rentals = $query->latest()->paginate(12);
        $types = ['car', 'bike', 'scooter', 'bicycle', 'equipment'];
        $locations = Rental::available()->distinct()->pluck('location');

        return view('frontend.rentals.index', compact('rentals', 'types', 'locations'));
    }

    public function show($id)
    {
        $rental = Rental::available()->findOrFail($id);
        return view('frontend.rentals.show', compact('rental'));
    }
}

<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Travel\Hotel;
use App\Models\Travel\Transport;
use Illuminate\Http\Request;

class TravelCalculatorController extends Controller
{
    public function index()
    {
        $destinations = ['Kathmandu', 'Pokhara', 'Chitwan', 'Lumbini', 'Everest Region', 'Annapurna Region'];
        return view('frontend.calculator.index', compact('destinations'));
    }

    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'destination' => 'required|string',
            'duration' => 'required|integer|min:1|max:30',
            'travelers' => 'required|integer|min:1|max:20',
            'hotel_type' => 'required|in:budget,standard,luxury',
            'transport_type' => 'required|in:bus,flight,private',
            'include_guide' => 'boolean',
        ]);

        // Base costs by destination (per person per day)
        $baseCosts = [
            'Kathmandu' => ['budget' => 30, 'standard' => 60, 'luxury' => 120],
            'Pokhara' => ['budget' => 25, 'standard' => 50, 'luxury' => 100],
            'Chitwan' => ['budget' => 35, 'standard' => 70, 'luxury' => 140],
            'Lumbini' => ['budget' => 20, 'standard' => 40, 'luxury' => 80],
            'Everest Region' => ['budget' => 50, 'standard' => 100, 'luxury' => 200],
            'Annapurna Region' => ['budget' => 45, 'standard' => 90, 'luxury' => 180],
        ];

        // Transport costs (per person)
        $transportCosts = [
            'Kathmandu' => ['bus' => 10, 'flight' => 120, 'private' => 50],
            'Pokhara' => ['bus' => 8, 'flight' => 100, 'private' => 40],
            'Chitwan' => ['bus' => 12, 'flight' => 130, 'private' => 60],
            'Lumbini' => ['bus' => 15, 'flight' => 150, 'private' => 70],
        ];

        $destination = $validated['destination'];
        $duration = $validated['duration'];
        $travelers = $validated['travelers'];
        $hotelType = $validated['hotel_type'];
        $transportType = $validated['transport_type'];
        $includeGuide = $validated['include_guide'] ?? false;

        // Calculations
        $hotelCostPerDay = $baseCosts[$destination][$hotelType] ?? 50;
        $hotelTotal = $hotelCostPerDay * $duration * $travelers;

        $transportCost = $transportCosts[$destination][$transportType] ?? 30;
        $transportTotal = $transportCost * $travelers;

        // Guide cost ($30 per day)
        $guideTotal = $includeGuide ? (30 * $duration) : 0;

        // Meal cost ($15 per person per day)
        $mealTotal = 15 * $duration * $travelers;

        // Activities cost ($20 per person per day)
        $activitiesTotal = 20 * $duration * $travelers;

        $subtotal = $hotelTotal + $transportTotal + $guideTotal + $mealTotal + $activitiesTotal;
        $tax = $subtotal * 0.13;
        $total = $subtotal + $tax;

        $breakdown = [
            'hotel' => ['name' => 'Accommodation', 'cost' => $hotelTotal],
            'transport' => ['name' => 'Transport', 'cost' => $transportTotal],
            'guide' => ['name' => 'Guide Service', 'cost' => $guideTotal],
            'meals' => ['name' => 'Meals', 'cost' => $mealTotal],
            'activities' => ['name' => 'Activities & Tours', 'cost' => $activitiesTotal],
        ];

        return view('frontend.calculator.result', compact(
            'destination',
            'duration',
            'travelers',
            'hotelType',
            'transportType',
            'includeGuide',
            'subtotal',
            'tax',
            'total',
            'breakdown'
        ));
    }
}

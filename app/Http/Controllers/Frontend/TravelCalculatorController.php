<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\Customer;
use App\Models\Crm\Lead;
use App\Models\Travel\Destination;
use App\Models\Travel\GuideProfile;
use App\Models\Travel\Hotel;
use App\Models\Travel\Transport;
use Illuminate\Http\Request;

class TravelCalculatorController extends Controller
{
    public function index()
    {
        $configuredDestinations = array_keys(config('travel-calculator.base_costs', []));
        $dbDestinations = Destination::active()->orderBy('name')->pluck('name')->all();
        $destinations = array_values(array_unique(array_merge($configuredDestinations, $dbDestinations)));

        return view('frontend.calculator.index', compact('destinations'));
    }

    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'destination' => 'required|string|max:255',
            'duration' => 'required|integer|min:1|max:60',
            'travelers' => 'required|integer|min:1|max:50',
            'hotel_type' => 'required|in:budget,standard,luxury',
            'transport_type' => 'required|in:bus,flight,private',
            'include_guide' => 'nullable|boolean',
        ]);

        $destination = $validated['destination'];
        $duration = (int) $validated['duration'];
        $travelers = (int) $validated['travelers'];
        $hotelType = $validated['hotel_type'];
        $transportType = $validated['transport_type'];
        $includeGuide = $request->boolean('include_guide');

        $baseCosts = config('travel-calculator.base_costs', []);
        $defaultBase = config('travel-calculator.default_base_cost', ['budget' => 35, 'standard' => 70, 'luxury' => 140]);
        $transportCosts = config('travel-calculator.transport_costs', []);
        $defaultTransport = config('travel-calculator.default_transport_cost', ['bus' => 20, 'flight' => 150, 'private' => 80]);

        // Pull live DB averages when available, falling back to config defaults.
        $hotelAvg = $this->resolveHotelDailyRate($destination, $hotelType)
            ?? ($baseCosts[$destination][$hotelType] ?? $defaultBase[$hotelType]);
        $transportRate = $this->resolveTransportRate($transportType)
            ?? ($transportCosts[$destination][$transportType] ?? $defaultTransport[$transportType]);
        $guideDaily = (float) (GuideProfile::active()->avg('daily_rate') ?: config('travel-calculator.guide_daily_rate', 30));
        $mealDaily = (float) config('travel-calculator.meal_daily_per_person', 15);
        $activityDaily = (float) config('travel-calculator.activities_daily_per_person', 20);
        $taxRate = (float) config('finance.tax_rate', 0.13);

        $hotelTotal = round($hotelAvg * $duration * $travelers, 2);
        $transportTotal = round($transportRate * $travelers, 2);
        $guideTotal = $includeGuide ? round($guideDaily * $duration, 2) : 0.0;
        $mealTotal = round($mealDaily * $duration * $travelers, 2);
        $activitiesTotal = round($activityDaily * $duration * $travelers, 2);

        $subtotal = round($hotelTotal + $transportTotal + $guideTotal + $mealTotal + $activitiesTotal, 2);
        $tax = round($subtotal * $taxRate, 2);
        $total = round($subtotal + $tax, 2);

        $breakdown = [
            'hotel' => ['name' => 'Accommodation (' . ucfirst($hotelType) . ')', 'cost' => $hotelTotal],
            'transport' => ['name' => 'Transport (' . ucfirst($transportType) . ')', 'cost' => $transportTotal],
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
            'breakdown',
            'taxRate'
        ));
    }

    public function requestQuote(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'destination' => 'required|string|max:255',
            'duration' => 'required|integer|min:1|max:60',
            'travelers' => 'required|integer|min:1|max:50',
            'estimated_total' => 'required|numeric|min:0',
            'hotel_type' => 'nullable|string|max:50',
            'transport_type' => 'nullable|string|max:50',
            'include_guide' => 'nullable|boolean',
            'notes' => 'nullable|string|max:2000',
        ]);

        $customer = Customer::findOrCreateFromContact([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ], 'calculator');

        $lead = Lead::create([
            'customer_id' => $customer->id,
            'title' => "{$validated['destination']} ({$validated['duration']} days, {$validated['travelers']} pax)",
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'destination' => $validated['destination'],
            'travelers' => (int) $validated['travelers'],
            'estimated_value' => (float) $validated['estimated_total'],
            'currency' => config('travel-calculator.currency', 'USD'),
            'status' => 'new',
            'source' => 'calculator',
            'score' => 55,
            'probability' => 35,
            'notes' => $validated['notes'] ?? null,
            'metadata' => [
                'duration' => (int) $validated['duration'],
                'hotel_type' => $validated['hotel_type'] ?? null,
                'transport_type' => $validated['transport_type'] ?? null,
                'include_guide' => $request->boolean('include_guide'),
            ],
        ]);

        CrmActivity::record(
            $lead,
            'note',
            'Lead captured from Travel Cost Calculator',
            "Estimated: {$lead->currency} " . number_format((float) $lead->estimated_value, 2)
        );

        return redirect()->route('calculator.index')
            ->with('success', "Custom quote request received! Reference: {$lead->lead_number}. Our travel specialist will reach out shortly.");
    }

    protected function resolveHotelDailyRate(string $destination, string $tier): ?float
    {
        $starRange = match ($tier) {
            'budget' => [1, 2],
            'standard' => [3, 4],
            'luxury' => [5, 5],
            default => [1, 5],
        };

        $avg = Hotel::active()
            ->where(function ($q) use ($destination) {
                $q->where('city', 'like', "%{$destination}%")
                    ->orWhere('address', 'like', "%{$destination}%");
            })
            ->whereBetween('star_rating', $starRange)
            ->avg('base_price_per_night');

        return $avg ? round((float) $avg, 2) : null;
    }

    protected function resolveTransportRate(string $type): ?float
    {
        $avg = Transport::active()
            ->where('type', 'like', "%{$type}%")
            ->avg('price_per_person');

        return $avg ? round((float) $avg, 2) : null;
    }
}

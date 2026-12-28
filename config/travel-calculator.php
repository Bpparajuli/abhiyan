<?php

return [
    'currency' => env('TRAVEL_CALC_CURRENCY', 'USD'),
    'guide_daily_rate' => 30.00,
    'meal_daily_per_person' => 15.00,
    'activities_daily_per_person' => 20.00,

    // Fallback per-person-per-day accommodation costs when DB hotels are unavailable.
    'base_costs' => [
        'Kathmandu' => ['budget' => 30, 'standard' => 60, 'luxury' => 120],
        'Pokhara' => ['budget' => 25, 'standard' => 50, 'luxury' => 100],
        'Chitwan' => ['budget' => 35, 'standard' => 70, 'luxury' => 140],
        'Lumbini' => ['budget' => 20, 'standard' => 40, 'luxury' => 80],
        'Everest Region' => ['budget' => 50, 'standard' => 100, 'luxury' => 200],
        'Annapurna Region' => ['budget' => 45, 'standard' => 90, 'luxury' => 180],
        'Nagarkot' => ['budget' => 28, 'standard' => 55, 'luxury' => 115],
        'Mustang' => ['budget' => 45, 'standard' => 95, 'luxury' => 190],
    ],

    'default_base_cost' => ['budget' => 35, 'standard' => 70, 'luxury' => 140],

    // Fallback per-person transport costs when DB transports are unavailable.
    'transport_costs' => [
        'Kathmandu' => ['bus' => 10, 'flight' => 120, 'private' => 50],
        'Pokhara' => ['bus' => 12, 'flight' => 105, 'private' => 55],
        'Chitwan' => ['bus' => 15, 'flight' => 130, 'private' => 65],
        'Lumbini' => ['bus' => 18, 'flight' => 145, 'private' => 75],
        'Everest Region' => ['bus' => 35, 'flight' => 380, 'private' => 180],
        'Annapurna Region' => ['bus' => 25, 'flight' => 180, 'private' => 120],
        'Nagarkot' => ['bus' => 8, 'flight' => 0, 'private' => 35],
        'Mustang' => ['bus' => 40, 'flight' => 280, 'private' => 190],
    ],

    'default_transport_cost' => ['bus' => 20, 'flight' => 150, 'private' => 80],
];

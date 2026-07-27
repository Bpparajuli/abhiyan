@extends('layouts.app')

@section('title', 'Travel Cost Estimate')
@section('meta_description', 'Your estimated travel cost breakdown')

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-3xl">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Your Travel Cost Estimate</h1>
                <p class="text-gray-600 mt-2">{{ $destination }} • {{ $duration }} days • {{ $travelers }} travelers
                </p>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="bg-indigo-50 p-6 border-b">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-600">Total Estimated Cost</p>
                            <p class="text-3xl font-bold text-indigo-600">${{ number_format($total, 2) }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-gray-600">Per Person</p>
                            <p class="text-xl font-semibold">${{ number_format($total / $travelers, 2) }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <h2 class="text-lg font-semibold mb-4">Cost Breakdown</h2>
                    <div class="space-y-3">
                        @foreach ($breakdown as $item)
                            @if ($item['cost'] > 0)
                                <div class="flex justify-between items-center py-2 border-b">
                                    <span class="text-gray-600">{{ $item['name'] }}</span>
                                    <span class="font-medium">${{ number_format($item['cost'], 2) }}</span>
                                </div>
                            @endif
                        @endforeach
                        <div class="flex justify-between items-center py-2 border-b font-semibold">
                            <span>Subtotal</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b text-gray-600">
                            <span>Tax (13%)</span>
                            <span>${{ number_format($tax, 2) }}</span>
                        </div>
                        <div class="flex justify-between items-center pt-3 text-lg font-bold">
                            <span>Total</span>
                            <span class="text-indigo-600">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>

                    <div class="mt-6 bg-gray-50 rounded-lg p-4">
                        <h3 class="font-semibold mb-2">Included in this estimate:</h3>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li>✓ Accommodation ({{ ucfirst($hotelType) }} category)</li>
                            <li>✓ {{ ucfirst($transportType) }} transportation</li>
                            @if ($includeGuide)
                                <li>✓ Professional tour guide</li>
                            @endif
                            <li>✓ Daily meals (breakfast, lunch, dinner)</li>
                            <li>✓ Activities and sightseeing tours</li>
                        </ul>
                    </div>

                    <div class="mt-6 flex justify-between">
                        <a href="{{ route('calculator.index') }}" class="text-indigo-600 hover:text-indigo-800">←
                            Recalculate</a>
                        <a href="{{ route('contact.index') }}"
                            class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">Request Custom
                            Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

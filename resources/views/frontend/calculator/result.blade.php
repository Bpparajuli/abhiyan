@extends('layouts.app')

@section('title', 'Travel Cost Estimate')
@section('meta_description', 'Your estimated travel cost breakdown')

@section('content')
    <div class="bg-brand-offwhite min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-3xl">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Your Travel Cost Estimate</h1>
                <p class="text-gray-600 mt-2">{{ $destination }} • {{ $duration }} days • {{ $travelers }} travelers
                </p>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="bg-brand-beige p-6 border-b">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-gray-600">Total Estimated Cost</p>
                            <p class="text-3xl font-bold text-brand-accent">${{ number_format($total, 2) }}</p>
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
                            <span class="text-brand-accent">${{ number_format($total, 2) }}</span>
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

                    <div class="mt-6 border-t pt-6">
                        <h3 class="text-lg font-semibold mb-3">Save Estimate &amp; Request a Custom Quote</h3>
                        <form method="POST" action="{{ route('calculator.request-quote') }}" class="space-y-4">
                            @csrf
                            <input type="hidden" name="destination" value="{{ $destination }}">
                            <input type="hidden" name="duration" value="{{ $duration }}">
                            <input type="hidden" name="travelers" value="{{ $travelers }}">
                            <input type="hidden" name="estimated_total" value="{{ $total }}">
                            <input type="hidden" name="hotel_type" value="{{ $hotelType }}">
                            <input type="hidden" name="transport_type" value="{{ $transportType }}">
                            <input type="hidden" name="include_guide" value="{{ $includeGuide ? 1 : 0 }}">

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <input type="text" name="name" placeholder="Your Full Name *" required class="rounded-md border-gray-300 text-sm">
                                <input type="email" name="email" placeholder="Email Address *" required class="rounded-md border-gray-300 text-sm">
                                <input type="tel" name="phone" placeholder="Phone / WhatsApp" class="rounded-md border-gray-300 text-sm">
                            </div>
                            <textarea name="notes" rows="2" placeholder="Preferred dates or special requests..." class="w-full rounded-md border-gray-300 text-sm"></textarea>

                            <div class="flex justify-between items-center">
                                <a href="{{ route('calculator.index') }}" class="text-brand-accent hover:text-brand-primary-dark text-sm">← Recalculate</a>
                                <button type="submit" class="bg-brand-primary text-white px-6 py-2 rounded-lg hover:bg-brand-accent text-sm font-medium">Request Custom Quote</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

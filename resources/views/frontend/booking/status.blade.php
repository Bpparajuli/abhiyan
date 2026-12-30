@extends('layouts.app')

@section('content')
    <div class="bg-brand-offwhite min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-2xl">
            <div class="bg-white rounded-lg shadow p-6">
                <h1 class="text-2xl font-bold text-gray-900 mb-2">Check Booking Status</h1>
                <p class="text-sm text-gray-600 mb-6">Enter both your booking number and the email used at checkout to verify ownership.</p>

                <form method="POST" action="{{ route('booking.lookup') }}" class="mb-8 space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Booking Number *</label>
                            <input type="text" name="booking_number" value="{{ old('booking_number') }}"
                                placeholder="e.g., TRV2026120001"
                                class="w-full rounded-md border-gray-300" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email') }}"
                                placeholder="you@example.com"
                                class="w-full rounded-md border-gray-300" required>
                        </div>
                    </div>
                    <button type="submit"
                        class="bg-brand-primary text-white px-6 py-2 rounded-lg hover:bg-brand-accent">Check Status</button>
                </form>

                @if (isset($booking))
                    <div class="border-t pt-6">
                        <h2 class="text-lg font-semibold mb-4">Booking #{{ $booking->booking_number }}</h2>

                        <div class="space-y-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Customer Name:</span>
                                <span class="font-medium">{{ $booking->customer_name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Email:</span>
                                <span>{{ $booking->customer_email }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Travel Dates:</span>
                                <span>{{ $booking->travel_start_date->format('M d, Y') }} - {{ $booking->travel_end_date->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status:</span>
                                <span class="px-2 py-1 rounded-full text-sm {{ $booking->status_badge }} capitalize">{{ $booking->status }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Payment Status:</span>
                                <span class="px-2 py-1 rounded-full text-sm {{ $booking->payment_status_badge }} capitalize">{{ $booking->payment_status }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Amount:</span>
                                <span class="font-bold">{{ $booking->currency ?: 'USD' }} {{ number_format((float) $booking->total_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Paid Amount:</span>
                                <span class="text-green-600">{{ $booking->currency ?: 'USD' }} {{ number_format((float) $booking->paid_amount, 2) }}</span>
                            </div>
                        </div>

                        @if ($booking->status === 'pending')
                            <div class="mt-6 bg-yellow-50 p-4 rounded-lg">
                                <p class="text-yellow-800 text-sm">Your booking is pending confirmation. We will notify you once confirmed.</p>
                            </div>
                        @elseif ($booking->status === 'confirmed')
                            <div class="mt-6 bg-green-50 p-4 rounded-lg">
                                <p class="text-green-800 text-sm">Your booking is confirmed! Please check your email for details.</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

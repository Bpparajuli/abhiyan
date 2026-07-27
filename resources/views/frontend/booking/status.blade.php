@extends('layouts.app')

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-2xl">
            <div class="bg-white rounded-lg shadow p-6">
                <h1 class="text-2xl font-bold text-gray-900 mb-6">Check Booking Status</h1>

                <form method="POST" action="{{ route('booking.lookup') }}" class="mb-8">
                    @csrf
                    <div class="flex gap-4">
                        <input type="text" name="booking_number"
                            placeholder="Enter your booking number (e.g., TRV2025010001)"
                            class="flex-1 rounded-md border-gray-300" required>
                        <button type="submit"
                            class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">Search</button>
                    </div>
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
                                <span>{{ $booking->travel_start_date->format('M d, Y') }} -
                                    {{ $booking->travel_end_date->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status:</span>
                                <span
                                    class="px-2 py-1 rounded-full text-sm {{ $booking->status_badge }} capitalize">{{ $booking->status }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Payment Status:</span>
                                <span
                                    class="px-2 py-1 rounded-full text-sm {{ $booking->payment_status_badge }} capitalize">{{ $booking->payment_status }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Amount:</span>
                                <span class="font-bold">${{ number_format($booking->total_amount, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Paid Amount:</span>
                                <span class="text-green-600">${{ number_format($booking->paid_amount, 2) }}</span>
                            </div>
                        </div>

                        @if ($booking->status == 'pending')
                            <div class="mt-6 bg-yellow-50 p-4 rounded-lg">
                                <p class="text-yellow-800 text-sm">Your booking is pending confirmation. We will notify you
                                    once confirmed.</p>
                            </div>
                        @elseif($booking->status == 'confirmed')
                            <div class="mt-6 bg-green-50 p-4 rounded-lg">
                                <p class="text-green-800 text-sm">Your booking is confirmed! Please check your email for
                                    details.</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('content')
    <div class="bg-brand-offwhite min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-3xl">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <!-- Success Header -->
                <div class="bg-green-50 p-6 text-center border-b">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-900">Booking Confirmed!</h1>
                    <p class="text-gray-600 mt-2">Thank you for booking with us. Your booking reference is:</p>
                    <p class="text-2xl font-mono font-bold text-brand-accent mt-2">{{ $booking->booking_number }}</p>
                </div>

                <div class="p-6">
                    <!-- Booking Details -->
                    <h2 class="text-lg font-semibold mb-4">Booking Details</h2>
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-sm text-gray-500">Name</p>
                            <p class="font-medium">{{ $booking->customer_name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Email</p>
                            <p class="font-medium">{{ $booking->customer_email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Phone</p>
                            <p class="font-medium">{{ $booking->customer_phone }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Travelers</p>
                            <p class="font-medium">{{ $booking->number_of_travelers }} people</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Travel Dates</p>
                            <p class="font-medium">{{ $booking->travel_start_date->format('M d, Y') }} -
                                {{ $booking->travel_end_date->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <p class="font-medium capitalize">{{ $booking->status }}</p>
                        </div>
                    </div>

                    <!-- Booked Items -->
                    <h2 class="text-lg font-semibold mb-4">Items Booked</h2>
                    <div class="space-y-3 mb-6">
                        @foreach ($summary['items'] as $item)
                            <div class="flex justify-between items-center border-b pb-3">
                                <div>
                                    <span
                                        class="px-2 py-1 text-xs rounded-full bg-gray-100">{{ ucfirst($item['type']) }}</span>
                                    <p class="font-medium mt-1">{{ $item['name'] }}</p>
                                </div>
                                <p class="font-semibold">${{ number_format($item['total'], 2) }}</p>
                            </div>
                        @endforeach
                    </div>

                    <!-- Payment Summary -->
                    <div class="bg-gray-50 rounded-lg p-4 mb-6">
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal:</span>
                                <span>${{ number_format($summary['subtotal'], 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tax (13%):</span>
                                <span>${{ number_format($summary['tax'], 2) }}</span>
                            </div>
                            <div class="flex justify-between border-t pt-2 font-bold">
                                <span>Total Amount:</span>
                                <span class="text-xl text-brand-accent">${{ number_format($summary['total'], 2) }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Next Steps -->
                    <div class="bg-blue-50 rounded-lg p-4 mb-6">
                        <h3 class="font-semibold mb-2">What's Next?</h3>
                        <ul class="space-y-2 text-sm text-gray-700">
                            <li>✓ A confirmation email has been sent to your email address</li>
                            <li>✓ Our team will contact you within 24 hours to confirm your booking</li>
                            <li>✓ You can check your booking status anytime using your booking number</li>
                        </ul>
                    </div>

                    <div class="flex justify-between">
                        <a href="{{ route('home') }}" class="text-brand-accent hover:text-brand-primary-dark">← Return to Home</a>
                        <a href="{{ route('booking.status') }}"
                            class="bg-brand-primary text-white px-6 py-2 rounded-lg hover:bg-brand-accent">Check Booking
                            Status</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

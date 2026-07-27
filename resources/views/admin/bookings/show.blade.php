@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">Booking #{{ $booking->booking_number }}</h1>
            <div class="space-x-2">
                <a href="{{ route('admin.bookings.edit', $booking) }}"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Edit Booking</a>
                <button onclick="window.print()"
                    class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">Print</button>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Customer Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Customer Information</h2>
                <div class="grid grid-cols-2 gap-4">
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
                </div>
                @if ($booking->special_requests)
                    <div class="mt-4">
                        <p class="text-sm text-gray-500">Special Requests</p>
                        <p class="text-sm">{{ $booking->special_requests }}</p>
                    </div>
                @endif
            </div>

            <!-- Booked Items -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Booked Items</h2>
                <div class="space-y-3">
                    @foreach ($summary['items'] as $item)
                        <div class="flex justify-between items-center border-b pb-3">
                            <div>
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100">{{ ucfirst($item['type']) }}</span>
                                <p class="font-medium mt-1">{{ $item['name'] }}</p>
                                <p class="text-sm text-gray-500">Qty: {{ $item['quantity'] }} ×
                                    ${{ number_format($item['price'], 2) }}</p>
                            </div>
                            <p class="font-semibold">${{ number_format($item['total'], 2) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Travel Dates -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Travel Details</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Start Date</p>
                        <p class="font-medium">{{ $booking->travel_start_date->format('F d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">End Date</p>
                        <p class="font-medium">{{ $booking->travel_end_date->format('F d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Duration</p>
                        <p class="font-medium">{{ $booking->travel_start_date->diffInDays($booking->travel_end_date) }}
                            days</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Booking Date</p>
                        <p class="font-medium">{{ $booking->booking_date->format('F d, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Payment Summary -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Payment Summary</h2>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal:</span>
                        <span>${{ number_format($summary['subtotal'], 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax (13%):</span>
                        <span>${{ number_format($summary['tax'], 2) }}</span>
                    </div>
                    <div class="flex justify-between border-t pt-2 font-semibold">
                        <span>Total:</span>
                        <span class="text-xl text-indigo-600">${{ number_format($summary['total'], 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Paid:</span>
                        <span class="text-green-600">${{ number_format($booking->paid_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Due:</span>
                        <span class="text-red-600">${{ number_format($booking->due_amount, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Booking Status</h2>
                <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" id="statusForm">
                    @csrf
                    <select name="status" class="w-full rounded-md border-gray-300 mb-3"
                        onchange="document.getElementById('statusForm').submit()">
                        <option value="pending" @selected($booking->status == 'pending')>Pending</option>
                        <option value="confirmed" @selected($booking->status == 'confirmed')>Confirmed</option>
                        <option value="completed" @selected($booking->status == 'completed')>Completed</option>
                        <option value="cancelled" @selected($booking->status == 'cancelled')>Cancelled</option>
                        <option value="refunded" @selected($booking->status == 'refunded')>Refunded</option>
                    </select>
                </form>
                <div class="mt-3 text-sm text-gray-500">
                    @if ($booking->confirmed_at)
                        <p>Confirmed on: {{ $booking->confirmed_at->format('M d, Y H:i') }}</p>
                    @endif
                    @if ($booking->cancelled_at)
                        <p>Cancelled on: {{ $booking->cancelled_at->format('M d, Y H:i') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

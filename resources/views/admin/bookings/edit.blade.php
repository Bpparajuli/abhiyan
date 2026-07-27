@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Booking #{{ $booking->booking_number }}</h1>
    </div>

    <form method="POST" action="{{ route('admin.bookings.update', $booking) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Customer Information</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Full Name *</label>
                        <input type="text" name="customer_name" required
                            value="{{ old('customer_name', $booking->customer_name) }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email *</label>
                        <input type="email" name="customer_email" required
                            value="{{ old('customer_email', $booking->customer_email) }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Phone *</label>
                        <input type="text" name="customer_phone" required
                            value="{{ old('customer_phone', $booking->customer_phone) }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Booking Status</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Booking Status</label>
                        <select name="status" class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="pending" @selected($booking->status == 'pending')>Pending</option>
                            <option value="confirmed" @selected($booking->status == 'confirmed')>Confirmed</option>
                            <option value="completed" @selected($booking->status == 'completed')>Completed</option>
                            <option value="cancelled" @selected($booking->status == 'cancelled')>Cancelled</option>
                            <option value="refunded" @selected($booking->status == 'refunded')>Refunded</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Payment Status</label>
                        <select name="payment_status" class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="unpaid" @selected($booking->payment_status == 'unpaid')>Unpaid</option>
                            <option value="partial" @selected($booking->payment_status == 'partial')>Partial</option>
                            <option value="paid" @selected($booking->payment_status == 'paid')>Paid</option>
                            <option value="refunded" @selected($booking->payment_status == 'refunded')>Refunded</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Paid Amount (USD)</label>
                        <input type="number" name="paid_amount" step="0.01"
                            value="{{ old('paid_amount', $booking->paid_amount) }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                        <p class="text-xs text-gray-500 mt-1">Due amount will be auto-calculated:
                            ${{ number_format($booking->total_amount - ($booking->paid_amount ?? 0), 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.bookings.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update
                Booking</button>
        </div>
    </form>
@endsection

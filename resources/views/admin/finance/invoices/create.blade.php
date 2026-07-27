@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Generate Invoice</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.finance.invoices.store') }}">
            @csrf

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Select Booking *</label>
                    <select name="booking_id" required class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">Select a booking</option>
                        @foreach ($bookings as $booking)
                            <option value="{{ $booking->id }}">#{{ $booking->booking_number }} -
                                {{ $booking->customer_name }} (${{ number_format($booking->total_amount, 2) }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="bg-yellow-50 p-4 rounded-lg">
                    <p class="text-sm text-yellow-800">
                        <strong>Note:</strong> Invoice will be generated based on the booking details including all items,
                        taxes, and total amount.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.finance.invoices.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Generate
                    Invoice</button>
            </div>
        </form>
    </div>
@endsection

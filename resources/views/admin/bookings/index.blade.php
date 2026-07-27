@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Bookings</h1>
    </div>

    <!-- Status Tabs -->
    <div class="flex space-x-2 mb-6 border-b">
        <a href="{{ route('admin.bookings.index') }}"
            class="px-4 py-2 {{ !request('status') ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-gray-500' }}">All</a>
        <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}"
            class="px-4 py-2 {{ request('status') == 'pending' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-gray-500' }}">Pending
            ({{ $statusCounts['pending'] }})</a>
        <a href="{{ route('admin.bookings.index', ['status' => 'confirmed']) }}"
            class="px-4 py-2 {{ request('status') == 'confirmed' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-gray-500' }}">Confirmed
            ({{ $statusCounts['confirmed'] }})</a>
        <a href="{{ route('admin.bookings.index', ['status' => 'completed']) }}"
            class="px-4 py-2 {{ request('status') == 'completed' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-gray-500' }}">Completed
            ({{ $statusCounts['completed'] }})</a>
        <a href="{{ route('admin.bookings.index', ['status' => 'cancelled']) }}"
            class="px-4 py-2 {{ request('status') == 'cancelled' ? 'border-b-2 border-indigo-600 text-indigo-600' : 'text-gray-500' }}">Cancelled
            ({{ $statusCounts['cancelled'] }})</a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <input type="text" name="search" placeholder="Search by name, email, booking #"
                    value="{{ request('search') }}" class="w-full rounded-md border-gray-300">
            </div>
            <div>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                    class="w-full rounded-md border-gray-300" placeholder="From">
            </div>
            <div>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                    class="w-full rounded-md border-gray-300" placeholder="To">
            </div>
            <div>
                <button type="submit"
                    class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Filter</button>
            </div>
            <div>
                <a href="{{ route('admin.bookings.index') }}"
                    class="w-full block text-center px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Reset</a>
            </div>
        </form>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking #</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Travel Dates</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Items</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($bookings as $booking)
                    <tr class="{{ $booking->trashed() ? 'bg-gray-50' : '' }}">
                        <td class="px-6 py-4 font-mono text-sm">{{ $booking->booking_number }}</td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $booking->customer_name }}</div>
                            <div class="text-sm text-gray-500">{{ $booking->customer_email }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            {{ $booking->travel_start_date->format('M d, Y') }} -
                            {{ $booking->travel_end_date->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @if ($booking->items)
                                <span class="px-2 py-1 bg-gray-100 rounded-full text-xs">{{ count($booking->items) }}
                                    item(s)</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 font-semibold">${{ number_format($booking->total_amount, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $booking->status_badge }}">
                                {{ ucfirst($booking->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $booking->payment_status_badge }}">
                                {{ ucfirst($booking->payment_status) }}
                            </span>
                            <div class="text-xs text-gray-500 mt-1">Paid: ${{ number_format($booking->paid_amount, 2) }}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if (!$booking->trashed())
                                <a href="{{ route('admin.bookings.show', $booking) }}"
                                    class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                <a href="{{ route('admin.bookings.edit', $booking) }}"
                                    class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                <form action="{{ route('admin.bookings.destroy', $booking) }}" method="POST"
                                    class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Delete this booking?')">Delete</button>
                                </form>
                            @else
                                <form action="{{ route('admin.bookings.restore', $booking->id) }}" method="POST"
                                    class="inline">
                                    @csrf @method('PUT')
                                    <button type="submit" class="text-green-600 hover:text-green-900 mr-3">Restore</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
    </div>
    <div class="mt-4">{{ $bookings->links() }}</div>
    </div>
@endsection

@extends('layouts.staff')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Booking #{{ $booking->booking_number }}</h1>
        <p class="text-gray-600">View booking details (read-only)</p>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="font-semibold text-gray-900 mb-2">Customer Information</h3>
                    <div class="space-y-1 text-sm">
                        <p><span class="text-gray-500">Name:</span> {{ $booking->customer_name }}</p>
                        <p><span class="text-gray-500">Email:</span> {{ $booking->customer_email }}</p>
                        <p><span class="text-gray-500">Phone:</span> {{ $booking->customer_phone }}</p>
                    </div>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 mb-2">Travel Details</h3>
                    <div class="space-y-1 text-sm">
                        <p><span class="text-gray-500">Travel Dates:</span>
                            {{ $booking->travel_start_date->format('M d, Y') }} -
                            {{ $booking->travel_end_date->format('M d, Y') }}</p>
                        <p><span class="text-gray-500">Travelers:</span> {{ $booking->number_of_travelers }} people</p>
                        <p><span class="text-gray-500">Status:</span>
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $booking->status_badge }}">{{ ucfirst($booking->status) }}</span>
                        </p>
                    </div>
                </div>
            </div>

            @if ($booking->items)
                <div class="mt-6">
                    <h3 class="font-semibold text-gray-900 mb-2">Booked Items</h3>
                    <div class="border rounded-lg overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Type</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Name</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Quantity</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Price</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($booking->items as $item)
                                    <tr>
                                        <td class="px-4 py-2 text-sm capitalize">{{ $item['type'] }}</td>
                                        <td class="px-4 py-2 text-sm">{{ $item['name'] }}</td>
                                        <td class="px-4 py-2 text-sm text-right">{{ $item['quantity'] }}</td>
                                        <td class="px-4 py-2 text-sm text-right">${{ number_format($item['price'], 2) }}
                                        </td>
                                        <td class="px-4 py-2 text-sm text-right">${{ number_format($item['total'], 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-gray-50">
                                <tr>
                                    <td colspan="4" class="px-4 py-2 text-right font-semibold">Total:</td>
                                    <td class="px-4 py-2 text-right font-bold">
                                        ${{ number_format($booking->total_amount, 2) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            @endif

            <div class="mt-6 flex justify-end">
                <a href="{{ route('staff.tasks.index') }}" class="text-indigo-600 hover:text-indigo-800">← Back to
                    Tasks</a>
            </div>
        </div>
    </div>
@endsection

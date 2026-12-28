@extends('layouts.admin')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Quote #{{ $quote->quote_number }}</h1>
            <p class="text-sm text-gray-500">
                {{ $quote->title }} •
                <span class="px-2 py-0.5 rounded-full text-xs {{ $quote->status_badge }}">{{ ucfirst($quote->status) }}</span>
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('quotes.public', $quote->share_token) }}" target="_blank" class="border px-4 py-2 rounded-lg text-sm hover:bg-gray-50">Public Client Link</a>
            <form method="POST" action="{{ route('admin.crm.quotes.send', $quote) }}">
                @csrf
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">Send to Client</button>
            </form>
            @if ($quote->canConvert())
                <form method="POST" action="{{ route('admin.crm.quotes.convert', $quote) }}">
                    @csrf
                    <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-emerald-700">Convert to Booking</button>
                </form>
            @elseif ($quote->booking)
                <a href="{{ route('admin.bookings.show', $quote->booking) }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-emerald-700">View Booking #{{ $quote->booking->booking_number }}</a>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-lg shadow p-6 space-y-6">
            <div class="grid grid-cols-2 gap-4 text-sm border-b pb-4">
                <div>
                    <p class="text-gray-500">Customer</p>
                    <p class="font-semibold">{{ $quote->customer_name }}</p>
                    <p class="text-gray-600">{{ $quote->customer_email }} {{ $quote->customer_phone }}</p>
                </div>
                <div class="text-right">
                    <p class="text-gray-500">Valid Until</p>
                    <p class="font-semibold">{{ optional($quote->valid_until)->format('M d, Y') ?? '—' }}</p>
                    <p class="text-gray-600">{{ $quote->travelers }} traveler(s)</p>
                </div>
            </div>

            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b text-left text-gray-500">
                        <th class="py-2">Item</th>
                        <th class="py-2 text-right">Qty</th>
                        <th class="py-2 text-right">Price</th>
                        <th class="py-2 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach (($quote->items ?? []) as $item)
                        <tr class="border-b">
                            <td class="py-2">{{ $item['name'] }} <span class="text-xs text-gray-400">({{ ucfirst($item['type'] ?? 'service') }})</span></td>
                            <td class="py-2 text-right">{{ $item['quantity'] }}</td>
                            <td class="py-2 text-right">{{ $quote->currency }} {{ number_format((float) $item['price'], 2) }}</td>
                            <td class="py-2 text-right font-medium">{{ $quote->currency }} {{ number_format((float) $item['total'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="text-sm">
                    <tr><td colspan="3" class="py-2 text-right text-gray-600">Subtotal</td><td class="py-2 text-right">{{ $quote->currency }} {{ number_format((float) $quote->subtotal, 2) }}</td></tr>
                    <tr><td colspan="3" class="py-2 text-right text-gray-600">Tax ({{ round($quote->tax_rate * 100, 1) }}%)</td><td class="py-2 text-right">{{ $quote->currency }} {{ number_format((float) $quote->tax, 2) }}</td></tr>
                    @if ($quote->discount > 0)
                        <tr><td colspan="3" class="py-2 text-right text-green-700">Discount</td><td class="py-2 text-right text-green-700">-{{ $quote->currency }} {{ number_format((float) $quote->discount, 2) }}</td></tr>
                    @endif
                    <tr class="border-t font-bold text-base"><td colspan="3" class="py-2 text-right">Total</td><td class="py-2 text-right text-indigo-700">{{ $quote->currency }} {{ number_format((float) $quote->total_amount, 2) }}</td></tr>
                </tfoot>
            </table>

            @if ($quote->inclusions || $quote->exclusions)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm border-t pt-4">
                    @if ($quote->inclusions)
                        <div><h3 class="font-semibold text-green-700 mb-1">Inclusions</h3><p class="whitespace-pre-line text-gray-700">{{ $quote->inclusions }}</p></div>
                    @endif
                    @if ($quote->exclusions)
                        <div><h3 class="font-semibold text-red-700 mb-1">Exclusions</h3><p class="whitespace-pre-line text-gray-700">{{ $quote->exclusions }}</p></div>
                    @endif
                </div>
            @endif
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold mb-3">Activity Timeline</h2>
            <div class="space-y-3 text-sm">
                @forelse ($quote->activities as $activity)
                    <div class="border-l-2 border-indigo-400 pl-3">
                        <p class="font-medium">{{ $activity->title }}</p>
                        @if ($activity->description)<p class="text-xs text-gray-600">{{ $activity->description }}</p>@endif
                        <p class="text-xs text-gray-400">{{ $activity->performed_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="text-xs text-gray-500">No activity yet.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@extends('layouts.admin')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Quotations &amp; Proposals</h1>
            <p class="text-sm text-gray-500">Build shareable quotes and convert approved quotes to bookings in one click.</p>
        </div>
        <a href="{{ route('admin.crm.quotes.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">+ New Quote</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quote</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Valid Until</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($quotes as $quote)
                    <tr>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.crm.quotes.show', $quote) }}" class="font-semibold text-indigo-600 hover:underline">#{{ $quote->quote_number }}</a>
                            <div class="text-xs text-gray-500">{{ $quote->title }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div>{{ $quote->customer_name }}</div>
                            <div class="text-xs text-gray-500">{{ $quote->customer_email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $quote->status_badge }}">{{ ucfirst($quote->status) }}</span>
                        </td>
                        <td class="px-6 py-4 text-xs">{{ optional($quote->valid_until)->format('M d, Y') ?? '—' }}</td>
                        <td class="px-6 py-4 text-right font-semibold">{{ $quote->currency }} {{ number_format((float) $quote->total_amount, 2) }}</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('admin.crm.quotes.show', $quote) }}" class="text-indigo-600 hover:underline">Open</a>
                            <a href="{{ route('quotes.public', $quote->share_token) }}" target="_blank" class="text-gray-600 hover:underline">Client Link</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">No quotes created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $quotes->links() }}</div>
@endsection

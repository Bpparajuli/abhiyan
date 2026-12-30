@extends('layouts.app')

@section('title', 'Quote #' . $quote->quote_number)

@section('content')
    <div class="bg-brand-offwhite min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-3xl">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="bg-brand-primary-dark text-white p-6 flex flex-wrap justify-between items-center gap-3">
                    <div>
                        <p class="text-brand-ivory/90 text-sm">{{ config('finance.company.name', 'Abhiyan Travel Agency') }}</p>
                        <h1 class="text-2xl font-bold">{{ $quote->title }}</h1>
                        <p class="text-sm text-brand-ivory/90 mt-1">Quote #{{ $quote->quote_number }} • Prepared for {{ $quote->customer_name }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white text-brand-primary uppercase">{{ $quote->status }}</span>
                </div>

                <div class="p-6 space-y-6">
                    <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 border-b pb-4">
                        <div>
                            <strong>Travel Dates:</strong><br>
                            {{ optional($quote->travel_start_date)->format('M d, Y') ?? 'Flexible' }}
                            @if ($quote->travel_end_date) – {{ $quote->travel_end_date->format('M d, Y') }}@endif
                        </div>
                        <div class="text-right">
                            <strong>Valid Until:</strong><br>
                            {{ optional($quote->valid_until)->format('M d, Y') ?? '—' }}
                        </div>
                    </div>

                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b text-left text-gray-500">
                                <th class="py-2">Description</th>
                                <th class="py-2 text-right">Qty</th>
                                <th class="py-2 text-right">Price</th>
                                <th class="py-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (($quote->items ?? []) as $item)
                                <tr class="border-b">
                                    <td class="py-2">{{ $item['name'] }}</td>
                                    <td class="py-2 text-right">{{ $item['quantity'] }}</td>
                                    <td class="py-2 text-right">{{ $quote->currency }} {{ number_format((float) $item['price'], 2) }}</td>
                                    <td class="py-2 text-right font-medium">{{ $quote->currency }} {{ number_format((float) $item['total'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr><td colspan="3" class="py-2 text-right text-gray-600">Subtotal</td><td class="py-2 text-right">{{ $quote->currency }} {{ number_format((float) $quote->subtotal, 2) }}</td></tr>
                            <tr><td colspan="3" class="py-2 text-right text-gray-600">Tax</td><td class="py-2 text-right">{{ $quote->currency }} {{ number_format((float) $quote->tax, 2) }}</td></tr>
                            @if ($quote->discount > 0)
                                <tr><td colspan="3" class="py-2 text-right text-green-700">Discount</td><td class="py-2 text-right text-green-700">-{{ $quote->currency }} {{ number_format((float) $quote->discount, 2) }}</td></tr>
                            @endif
                            <tr class="border-t font-bold text-lg"><td colspan="3" class="py-3 text-right">Total</td><td class="py-3 text-right text-brand-primary">{{ $quote->currency }} {{ number_format((float) $quote->total_amount, 2) }}</td></tr>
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

                    @if (in_array($quote->status, ['draft', 'sent', 'viewed']))
                        <div class="border-t pt-6 flex flex-wrap justify-end gap-3">
                            <form method="POST" action="{{ route('quotes.public.reject', $quote->share_token) }}" class="flex gap-2">
                                @csrf
                                <input type="text" name="reason" placeholder="Request changes (optional)" class="rounded-md border-gray-300 text-sm">
                                <button type="submit" class="px-4 py-2 border border-red-300 text-red-700 rounded-lg text-sm hover:bg-red-50">Request Changes / Decline</button>
                            </form>
                            <form method="POST" action="{{ route('quotes.public.accept', $quote->share_token) }}">
                                @csrf
                                <button type="submit" class="px-6 py-2 bg-emerald-600 text-white rounded-lg text-sm font-semibold hover:bg-emerald-700">Accept Quote</button>
                            </form>
                        </div>
                    @elseif ($quote->status === 'accepted' || $quote->status === 'converted')
                        <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-4 text-emerald-800 text-sm">
                            This quote has been accepted. Thank you for choosing {{ config('finance.company.name', 'Abhiyan Travel Agency') }}!
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

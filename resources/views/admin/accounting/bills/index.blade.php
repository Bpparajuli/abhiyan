@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Vendor Bills (Accounts Payable)</h1>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">Bill</th>
                        <th class="px-4 py-3 text-left">Vendor</th>
                        <th class="px-4 py-3 text-right">Total / Due</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($bills as $bill)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="font-mono font-semibold">{{ $bill->bill_number }}</div>
                                <div class="text-xs text-gray-500">Due {{ $bill->due_date->format('M d, Y') }}@if($bill->booking) • #{{ $bill->booking->booking_number }}@endif</div>
                            </td>
                            <td class="px-4 py-3">{{ $bill->vendor->name }}</td>
                            <td class="px-4 py-3 text-right font-mono">{{ $bill->currency }} {{ number_format((float) $bill->total_amount, 2) }}<div class="text-xs text-red-600">Due: {{ number_format((float) $bill->due_amount, 2) }}</div></td>
                            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs {{ $bill->status_badge }} uppercase">{{ $bill->status }}</span></td>
                            <td class="px-4 py-3 text-right space-y-1">
                                @if ($bill->status === 'draft')
                                    <form method="POST" action="{{ route('admin.accounting.bills.approve', $bill) }}">
                                        @csrf
                                        <button class="text-xs bg-blue-600 text-white px-2.5 py-1 rounded">Approve</button>
                                    </form>
                                @elseif (in_array($bill->status, ['approved', 'partial']) && $accounts->isNotEmpty())
                                    <form method="POST" action="{{ route('admin.accounting.bills.pay', $bill) }}" class="flex gap-1 justify-end items-center">
                                        @csrf
                                        <input type="hidden" name="amount" value="{{ $bill->due_amount }}">
                                        <select name="account_id" class="text-xs rounded border-gray-300 py-1">
                                            @foreach ($accounts as $acct)
                                                <option value="{{ $acct->id }}">{{ $acct->name }}</option>
                                            @endforeach
                                        </select>
                                        <button class="text-xs bg-emerald-600 text-white px-2.5 py-1 rounded">Pay</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No vendor bills recorded.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-lg shadow p-6 h-fit">
            <h2 class="text-lg font-semibold mb-4">Record Vendor Bill</h2>
            <form method="POST" action="{{ route('admin.accounting.bills.store') }}" class="space-y-3 text-sm">
                @csrf
                <select name="vendor_id" required class="w-full rounded-md border-gray-300">
                    <option value="">Select Vendor *</option>
                    @foreach ($vendors as $v)<option value="{{ $v->id }}">{{ $v->name }}</option>@endforeach
                </select>
                <select name="booking_id" class="w-full rounded-md border-gray-300">
                    <option value="">Link to Booking (optional)</option>
                    @foreach ($bookings as $b)<option value="{{ $b->id }}">#{{ $b->booking_number }} — {{ $b->customer_name }}</option>@endforeach
                </select>
                <input name="description" required placeholder="Service Description *" class="w-full rounded-md border-gray-300">
                <div class="grid grid-cols-2 gap-2">
                    <input name="quantity" type="number" min="1" value="1" required class="rounded-md border-gray-300" placeholder="Qty">
                    <input name="unit_price" type="number" step="0.01" min="0" required class="rounded-md border-gray-300" placeholder="Unit Price">
                </div>
                <input name="tax" type="number" step="0.01" min="0" value="0" class="w-full rounded-md border-gray-300" placeholder="Tax">
                <div class="grid grid-cols-2 gap-2">
                    <input name="bill_date" type="date" value="{{ date('Y-m-d') }}" required class="rounded-md border-gray-300">
                    <input name="due_date" type="date" value="{{ date('Y-m-d', strtotime('+15 days')) }}" required class="rounded-md border-gray-300">
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">Save Draft Bill</button>
            </form>
        </div>
    </div>
@endsection

@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Expense Claims</h1>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">Claim</th>
                        <th class="px-4 py-3 text-left">Submitted By</th>
                        <th class="px-4 py-3 text-right">Amount</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($claims as $claim)
                        <tr>
                            <td class="px-4 py-3"><div class="font-semibold">{{ $claim->title }}</div><div class="text-xs text-gray-500">{{ $claim->claim_number }} • {{ $claim->expense_date->format('M d, Y') }}</div></td>
                            <td class="px-4 py-3">{{ $claim->user->name }}</td>
                            <td class="px-4 py-3 text-right font-mono">{{ $claim->currency }} {{ number_format((float) $claim->amount, 2) }}</td>
                            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs {{ $claim->status_badge }} uppercase">{{ $claim->status }}</span></td>
                            <td class="px-4 py-3 text-right space-x-1">
                                @if ($claim->status === 'pending')
                                    <form method="POST" action="{{ route('admin.accounting.expenses.approve', $claim) }}" class="inline">@csrf<button class="text-xs bg-blue-600 text-white px-2 py-1 rounded">Approve</button></form>
                                    <form method="POST" action="{{ route('admin.accounting.expenses.reject', $claim) }}" class="inline">@csrf<button class="text-xs bg-red-600 text-white px-2 py-1 rounded">Reject</button></form>
                                @elseif ($claim->status === 'approved' && $accounts->isNotEmpty())
                                    <form method="POST" action="{{ route('admin.accounting.expenses.pay', $claim) }}" class="inline-flex gap-1">
                                        @csrf
                                        <select name="account_id" class="text-xs rounded border-gray-300 py-1">@foreach ($accounts as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select>
                                        <button class="text-xs bg-emerald-600 text-white px-2 py-1 rounded">Pay</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No expense claims submitted yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-lg shadow p-6 h-fit">
            <h2 class="text-lg font-semibold mb-4">Submit Expense Claim</h2>
            <form method="POST" action="{{ route('admin.accounting.expenses.store') }}" enctype="multipart/form-data" class="space-y-3 text-sm">
                @csrf
                <input name="title" required placeholder="Title (e.g., EBC Permit Fee)" class="w-full rounded-md border-gray-300">
                <input name="category" value="operational" required class="w-full rounded-md border-gray-300">
                <select name="booking_id" class="w-full rounded-md border-gray-300">
                    <option value="">Trip Booking (optional)</option>
                    @foreach ($bookings as $b)<option value="{{ $b->id }}">#{{ $b->booking_number }}</option>@endforeach
                </select>
                <div class="grid grid-cols-2 gap-2">
                    <input name="amount" type="number" step="0.01" min="0.01" required placeholder="Amount" class="rounded-md border-gray-300">
                    <input name="expense_date" type="date" value="{{ date('Y-m-d') }}" required class="rounded-md border-gray-300">
                </div>
                <input name="receipt" type="file" class="w-full text-xs">
                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">Submit Claim</button>
            </form>
        </div>
    </div>
@endsection

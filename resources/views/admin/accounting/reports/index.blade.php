@extends('layouts.admin')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Financial Statements &amp; Trip Profitability</h1>
        <form method="GET" class="flex gap-2 items-center text-sm">
            <input type="date" name="start_date" value="{{ $startDate }}" class="rounded-md border-gray-300">
            <span>to</span>
            <input type="date" name="end_date" value="{{ $endDate }}" class="rounded-md border-gray-300">
            <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md">Run</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6 text-sm">
        <div class="bg-white p-4 rounded-lg shadow"><div class="text-gray-500">Revenue (P&amp;L)</div><div class="text-2xl font-bold text-emerald-600">${{ number_format($pnl['total_revenue'], 2) }}</div></div>
        <div class="bg-white p-4 rounded-lg shadow"><div class="text-gray-500">Expenses (P&amp;L)</div><div class="text-2xl font-bold text-red-600">${{ number_format($pnl['total_expense'], 2) }}</div></div>
        <div class="bg-white p-4 rounded-lg shadow"><div class="text-gray-500">Net Income</div><div class="text-2xl font-bold text-indigo-600">${{ number_format($pnl['net_income'], 2) }}</div></div>
        <div class="bg-white p-4 rounded-lg shadow"><div class="text-gray-500">Trial Balance</div><div class="text-lg font-bold {{ $trialBalance['is_balanced'] ? 'text-green-600' : 'text-red-600' }}">{{ $trialBalance['is_balanced'] ? 'BALANCED' : 'CHECK GL' }}</div><div class="text-xs text-gray-500">Dr ${{ number_format($trialBalance['total_debit'], 2) }} / Cr ${{ number_format($trialBalance['total_credit'], 2) }}</div></div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-5 text-sm">
            <h2 class="font-bold text-lg mb-3">Balance Sheet <span class="text-xs {{ $balanceSheet['is_balanced'] ? 'text-green-600' : 'text-red-600' }}">({{ $balanceSheet['is_balanced'] ? 'Balanced' : 'Unbalanced' }})</span></h2>
            <p class="font-semibold text-gray-700 mt-2">Assets (${{ number_format($balanceSheet['total_assets'], 2) }})</p>
            @foreach ($balanceSheet['assets'] as $r)<div class="flex justify-between py-0.5"><span>{{ $r['code'] }} {{ $r['name'] }}</span><span class="font-mono">${{ number_format($r['amount'], 2) }}</span></div>@endforeach
            <p class="font-semibold text-gray-700 mt-3">Liabilities (${{ number_format($balanceSheet['total_liabilities'], 2) }})</p>
            @foreach ($balanceSheet['liabilities'] as $r)<div class="flex justify-between py-0.5"><span>{{ $r['code'] }} {{ $r['name'] }}</span><span class="font-mono">${{ number_format($r['amount'], 2) }}</span></div>@endforeach
            <p class="font-semibold text-gray-700 mt-3">Equity (${{ number_format($balanceSheet['total_equity'], 2) }})</p>
            @foreach ($balanceSheet['equity'] as $r)<div class="flex justify-between py-0.5"><span>{{ $r['code'] }} {{ $r['name'] }}</span><span class="font-mono">${{ number_format($r['amount'], 2) }}</span></div>@endforeach
        </div>

        <div class="bg-white rounded-lg shadow p-5 text-sm space-y-4">
            <div>
                <h2 class="font-bold text-lg mb-2">AR Aging (Unpaid Customer Invoices)</h2>
                <div class="grid grid-cols-5 gap-2 text-center">
                    @foreach (['current'=>'Current','1_30'=>'1-30d','31_60'=>'31-60d','61_90'=>'61-90d','90_plus'=>'90+d'] as $k=>$lbl)
                        <div class="bg-gray-50 rounded p-2"><div class="text-xs text-gray-500">{{ $lbl }}</div><div class="font-mono font-semibold">${{ number_format($arAging[$k] ?? 0, 0) }}</div></div>
                    @endforeach
                </div>
            </div>
            <div>
                <h2 class="font-bold text-lg mb-2">AP Aging (Unpaid Vendor Bills)</h2>
                <div class="grid grid-cols-5 gap-2 text-center">
                    @foreach (['current'=>'Current','1_30'=>'1-30d','31_60'=>'31-60d','61_90'=>'61-90d','90_plus'=>'90+d'] as $k=>$lbl)
                        <div class="bg-gray-50 rounded p-2"><div class="text-xs text-gray-500">{{ $lbl }}</div><div class="font-mono font-semibold">${{ number_format($apAging[$k] ?? 0, 0) }}</div></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <div class="px-5 py-3 border-b font-bold text-lg">Trip / Booking Profitability</div>
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left">Booking</th>
                    <th class="px-5 py-3 text-right">Revenue</th>
                    <th class="px-5 py-3 text-right">Supplier Bills</th>
                    <th class="px-5 py-3 text-right">Claims</th>
                    <th class="px-5 py-3 text-right">Net Profit</th>
                    <th class="px-5 py-3 text-right">Margin</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($profitability as $row)
                    <tr>
                        <td class="px-5 py-3"><a href="{{ route('admin.bookings.show', $row['booking']) }}" class="text-indigo-600 font-semibold hover:underline">#{{ $row['booking']->booking_number }}</a> — {{ $row['booking']->customer_name }}</td>
                        <td class="px-5 py-3 text-right font-mono">${{ number_format($row['revenue'], 2) }}</td>
                        <td class="px-5 py-3 text-right font-mono">${{ number_format($row['supplier_cost'], 2) }}</td>
                        <td class="px-5 py-3 text-right font-mono">${{ number_format($row['expense_cost'], 2) }}</td>
                        <td class="px-5 py-3 text-right font-mono font-semibold {{ $row['net_profit'] >= 0 ? 'text-green-700' : 'text-red-600' }}">${{ number_format($row['net_profit'], 2) }}</td>
                        <td class="px-5 py-3 text-right font-mono">{{ $row['margin_pct'] }}%</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-6 text-center text-gray-500">No bookings to analyze yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

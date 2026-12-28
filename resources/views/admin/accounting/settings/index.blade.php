@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Accounting Settings, Transfers &amp; Bank Reconciliation</h1>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6 space-y-4">
            <h2 class="text-lg font-semibold">Tax / VAT Rules</h2>
            <table class="w-full text-sm">
                <tbody>
                    @foreach ($taxRules as $rule)
                        <tr class="border-b"><td class="py-1.5 font-mono">{{ $rule->code }}</td><td>{{ $rule->name }}</td><td class="text-right">{{ round($rule->rate * 100, 2) }}%</td><td class="text-right text-xs text-gray-500">{{ $rule->is_default ? 'Default' : $rule->applies_to }}</td></tr>
                    @endforeach
                </tbody>
            </table>
            <form method="POST" action="{{ route('admin.accounting.settings.tax-rules.store') }}" class="grid grid-cols-2 gap-2 text-sm pt-2 border-t">
                @csrf
                <input name="name" placeholder="Rule Name *" required class="rounded-md border-gray-300">
                <input name="code" placeholder="CODE *" required class="rounded-md border-gray-300 uppercase">
                <input name="rate" type="number" step="0.0001" min="0" max="1" placeholder="Rate (0.13)" required class="rounded-md border-gray-300">
                <select name="applies_to" class="rounded-md border-gray-300"><option value="all">All</option><option value="domestic">Domestic</option><option value="international">International</option><option value="service">Service</option></select>
                <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_default" value="1"> Default</label>
                <button class="bg-indigo-600 text-white py-1.5 rounded-md">Add Tax Rule</button>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow p-6 space-y-4">
            <h2 class="text-lg font-semibold">Exchange Rates</h2>
            <div class="max-h-40 overflow-y-auto text-sm">
                @foreach ($exchangeRates as $fx)
                    <div class="flex justify-between py-1 border-b font-mono text-xs"><span>1 {{ $fx->base_currency }} → {{ $fx->quote_currency }}</span><span>{{ $fx->rate }}</span><span class="text-gray-400">{{ $fx->effective_date->format('Y-m-d') }}</span></div>
                @endforeach
            </div>
            <form method="POST" action="{{ route('admin.accounting.settings.fx.store') }}" class="grid grid-cols-2 gap-2 text-sm pt-2 border-t">
                @csrf
                <input name="base_currency" value="USD" maxlength="3" required class="rounded-md border-gray-300 uppercase">
                <input name="quote_currency" placeholder="NPR" maxlength="3" required class="rounded-md border-gray-300 uppercase">
                <input name="rate" type="number" step="0.000001" min="0.000001" placeholder="Rate" required class="rounded-md border-gray-300">
                <input name="effective_date" type="date" value="{{ date('Y-m-d') }}" required class="rounded-md border-gray-300">
                <button class="col-span-2 bg-indigo-600 text-white py-1.5 rounded-md">Save Exchange Rate</button>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow p-6 space-y-3">
            <h2 class="text-lg font-semibold">Internal Account Transfer</h2>
            <form method="POST" action="{{ route('admin.accounting.settings.transfer') }}" class="space-y-2 text-sm">
                @csrf
                <div class="grid grid-cols-2 gap-2">
                    <select name="from_account_id" required class="rounded-md border-gray-300"><option value="">From Account</option>@foreach ($accounts as $a)<option value="{{ $a->id }}">{{ $a->name }} ({{ $a->currency }})</option>@endforeach</select>
                    <select name="to_account_id" required class="rounded-md border-gray-300"><option value="">To Account</option>@foreach ($accounts as $a)<option value="{{ $a->id }}">{{ $a->name }} ({{ $a->currency }})</option>@endforeach</select>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <input name="amount" type="number" step="0.01" min="0.01" required placeholder="Amount" class="rounded-md border-gray-300">
                    <input name="exchange_rate" type="number" step="0.000001" value="1" class="rounded-md border-gray-300" placeholder="FX Rate">
                </div>
                <input name="notes" placeholder="Reference / Notes" class="w-full rounded-md border-gray-300">
                <button class="w-full bg-gray-800 text-white py-2 rounded-md">Record Transfer</button>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow p-6 space-y-3">
            <h2 class="text-lg font-semibold">Bank Reconciliation (CSV Import &amp; Auto-Match)</h2>
            <form method="POST" action="{{ route('admin.accounting.settings.bank-import') }}" enctype="multipart/form-data" class="space-y-2 text-sm">
                @csrf
                <select name="account_id" required class="w-full rounded-md border-gray-300"><option value="">Select Bank Account</option>@foreach ($accounts as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach</select>
                <input name="csv" type="file" accept=".csv,.txt" required class="w-full text-xs">
                <p class="text-xs text-gray-500">CSV format: <code>date, description, amount, reference</code></p>
                <button class="w-full bg-emerald-600 text-white py-2 rounded-md">Import &amp; Auto-Match</button>
            </form>
            <div class="text-xs pt-2 border-t max-h-32 overflow-y-auto">
                @foreach ($bankLines->take(10) as $line)
                    <div class="flex justify-between py-1 border-b"><span>{{ $line->statement_date->format('Y-m-d') }} {{ $line->description }}</span><span class="{{ $line->status === 'matched' ? 'text-green-600 font-semibold' : 'text-amber-600' }}">{{ $line->status }} ({{ number_format((float) $line->amount, 2) }})</span></div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

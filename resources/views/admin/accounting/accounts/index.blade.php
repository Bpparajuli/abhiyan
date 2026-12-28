@extends('layouts.admin')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Chart of Accounts</h1>
            <p class="text-sm text-gray-500">Structured general ledger accounts for Assets, Liabilities, Equity, Revenue, and Expenses.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            @foreach (['asset' => 'Assets', 'liability' => 'Liabilities', 'equity' => 'Equity', 'revenue' => 'Revenue', 'expense' => 'Expenses'] as $type => $label)
                @php $rows = $grouped->get($type, collect()); @endphp
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="px-5 py-3 bg-gray-50 border-b font-semibold text-gray-800">{{ $label }} ({{ $rows->count() }})</div>
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($rows as $acct)
                                <tr>
                                    <td class="px-5 py-2.5 font-mono text-xs text-gray-600 w-24">{{ $acct->code }}</td>
                                    <td class="px-5 py-2.5 font-medium">{{ $acct->name }} @if($acct->is_system)<span class="text-xs text-indigo-600 ml-1">(System)</span>@endif</td>
                                    <td class="px-5 py-2.5 text-xs text-gray-500">{{ $acct->journal_lines_count }} lines</td>
                                    <td class="px-5 py-2.5 text-right">
                                        @if (!$acct->is_system && $acct->journal_lines_count === 0)
                                            <form method="POST" action="{{ route('admin.accounting.accounts.destroy', $acct) }}" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="text-red-600 text-xs hover:underline">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-3 text-xs text-gray-400">No {{ strtolower($label) }} accounts. Run `ChartOfAccountSeeder` to load defaults.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-lg shadow p-6 h-fit">
            <h2 class="text-lg font-semibold mb-4">Add Ledger Account</h2>
            <form method="POST" action="{{ route('admin.accounting.accounts.store') }}" class="space-y-3 text-sm">
                @csrf
                <div><label class="block text-gray-700 mb-1">Account Code *</label><input name="code" required placeholder="e.g. 5250" class="w-full rounded-md border-gray-300"></div>
                <div><label class="block text-gray-700 mb-1">Name *</label><input name="name" required placeholder="Office Rent" class="w-full rounded-md border-gray-300"></div>
                <div>
                    <label class="block text-gray-700 mb-1">Type *</label>
                    <select name="type" required class="w-full rounded-md border-gray-300">
                        <option value="asset">Asset</option>
                        <option value="liability">Liability</option>
                        <option value="equity">Equity</option>
                        <option value="revenue">Revenue</option>
                        <option value="expense">Expense</option>
                    </select>
                </div>
                <div><label class="block text-gray-700 mb-1">Sub-Type</label><input name="sub_type" placeholder="operating, bank, cogs..." class="w-full rounded-md border-gray-300"></div>
                <div><label class="block text-gray-700 mb-1">Currency</label><input name="currency" maxlength="3" value="USD" class="w-full rounded-md border-gray-300 uppercase"></div>
                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">Add Account</button>
            </form>
        </div>
    </div>
@endsection

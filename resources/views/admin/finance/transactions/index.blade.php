@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Transactions</h1>
        <a href="{{ route('admin.finance.transactions.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Add Transaction
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-green-50 rounded-lg shadow p-4">
            <div class="text-sm text-green-600">Total Income</div>
            <div class="text-2xl font-bold text-green-700">
                ${{ number_format($transactions->where('type', 'income')->sum('amount'), 2) }}</div>
        </div>
        <div class="bg-red-50 rounded-lg shadow p-4">
            <div class="text-sm text-red-600">Total Expense</div>
            <div class="text-2xl font-bold text-red-700">
                ${{ number_format($transactions->where('type', 'expense')->sum('amount'), 2) }}</div>
        </div>
        <div class="bg-blue-50 rounded-lg shadow p-4">
            <div class="text-sm text-blue-600">Net Balance</div>
            <div class="text-2xl font-bold text-blue-700">
                ${{ number_format($transactions->where('type', 'income')->sum('amount') - $transactions->where('type', 'expense')->sum('amount'), 2) }}
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <select name="type" class="w-full rounded-md border-gray-300">
                    <option value="">All Types</option>
                    <option value="income" @selected(request('type') == 'income')>Income</option>
                    <option value="expense" @selected(request('type') == 'expense')>Expense</option>
                </select>
            </div>
            <div>
                <select name="category" class="w-full rounded-md border-gray-300">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected(request('category') == $cat)>
                            {{ ucfirst(str_replace('_', ' ', $cat)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                    class="w-full rounded-md border-gray-300" placeholder="From">
            </div>
            <div>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                    class="w-full rounded-md border-gray-300" placeholder="To">
            </div>
            <div class="flex space-x-2">
                <button type="submit"
                    class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Filter</button>
                <a href="{{ route('admin.finance.transactions.index') }}"
                    class="flex-1 text-center px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Reset</a>
            </div>
        </form>
    </div>

    <!-- Transactions Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Account</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($transactions as $transaction)
                    <tr>
                        <td class="px-6 py-4 text-sm">{{ $transaction->transaction_date->format('M d, Y') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $transaction->type_badge }} capitalize">
                                {{ $transaction->type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">{{ ucfirst(str_replace('_', ' ', $transaction->category)) }}</td>
                        <td class="px-6 py-4 text-sm">{{ Str::limit($transaction->description, 50) }}</td>
                        <td class="px-6 py-4 text-sm">{{ $transaction->account->name }}</td>
                        <td
                            class="px-6 py-4 text-right font-semibold {{ $transaction->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                            {{ $transaction->type == 'income' ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <form action="{{ route('admin.finance.transactions.destroy', $transaction) }}" method="POST"
                                class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm"
                                    onclick="return confirm('Delete this transaction?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">No transactions found.</td>
                    </tr>
                @endforelse
            </tbody>
    </div>
    </div>

    <div class="mt-4">{{ $transactions->links() }}</div>
@endsection

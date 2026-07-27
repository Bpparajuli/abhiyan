@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Add Transaction</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.finance.transactions.store') }}">
            @csrf

            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Transaction Type *</label>
                        <select name="type" required class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="income">Income (Money In)</option>
                            <option value="expense">Expense (Money Out)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Category *</label>
                        <select name="category" required class="mt-1 block w-full rounded-md border-gray-300">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ ucfirst(str_replace('_', ' ', $cat)) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Amount *</label>
                        <input type="number" name="amount" step="0.01" required
                            class="mt-1 block w-full rounded-md border-gray-300" placeholder="0.00">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Transaction Date *</label>
                        <input type="date" name="transaction_date" required value="{{ date('Y-m-d') }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Account *</label>
                    <select name="account_id" required class="mt-1 block w-full rounded-md border-gray-300">
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}">{{ $account->name }} (Balance:
                                ${{ number_format($account->balance, 2) }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300"
                        placeholder="Optional description..."></textarea>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.finance.transactions.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Add
                    Transaction</button>
            </div>
        </form>
    </div>
@endsection

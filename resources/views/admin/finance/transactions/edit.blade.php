@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Transaction</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.finance.transactions.update', $transaction) }}">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Transaction Type *</label>
                        <select name="type" required class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="income" @selected($transaction->type == 'income')>Income (Money In)</option>
                            <option value="expense" @selected($transaction->type == 'expense')>Expense (Money Out)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Category *</label>
                        <select name="category" required class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="booking_payment" @selected($transaction->category == 'booking_payment')>Booking Payment</option>
                            <option value="salary" @selected($transaction->category == 'salary')>Salary</option>
                            <option value="operational" @selected($transaction->category == 'operational')>Operational</option>
                            <option value="marketing" @selected($transaction->category == 'marketing')>Marketing</option>
                            <option value="other" @selected($transaction->category == 'other')>Other</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Amount *</label>
                        <input type="number" name="amount" step="0.01" required
                            value="{{ old('amount', $transaction->amount) }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Transaction Date *</label>
                        <input type="date" name="transaction_date" required
                            value="{{ $transaction->transaction_date->format('Y-m-d') }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Account *</label>
                    <select name="account_id" required class="mt-1 block w-full rounded-md border-gray-300">
                        @foreach ($accounts as $account)
                            <option value="{{ $account->id }}" @selected($transaction->account_id == $account->id)>
                                {{ $account->name }} (Balance: ${{ number_format($account->balance, 2) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300">{{ old('description', $transaction->description) }}</textarea>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.finance.transactions.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update
                    Transaction</button>
            </div>
        </form>
    </div>
@endsection

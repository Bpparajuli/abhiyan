@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Account: {{ $account->name }}</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.finance.accounts.update', $account) }}">
            @csrf
            @method('PUT')

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Account Name *</label>
                    <input type="text" name="name" required value="{{ old('name', $account->name) }}"
                        class="mt-1 block w-full rounded-md border-gray-300">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Bank Name</label>
                        <input type="text" name="bank_name" value="{{ old('bank_name', $account->bank_name) }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Account Number</label>
                        <input type="text" name="account_number"
                            value="{{ old('account_number', $account->account_number) }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Currency</label>
                        <select name="currency" class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="USD" @selected($account->currency == 'USD')>USD - US Dollar</option>
                            <option value="EUR" @selected($account->currency == 'EUR')>EUR - Euro</option>
                            <option value="GBP" @selected($account->currency == 'GBP')>GBP - British Pound</option>
                            <option value="NPR" @selected($account->currency == 'NPR')>NPR - Nepalese Rupee</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Current Balance</label>
                        <input type="text" value="${{ number_format($account->balance, 2) }}" disabled
                            class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50">
                    </div>
                </div>

                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" @checked($account->is_active)
                            class="rounded border-gray-300">
                        <span class="ml-2 text-sm text-gray-700">Active Account</span>
                    </label>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <a href="{{ route('admin.finance.accounts.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update
                    Account</button>
            </div>
        </form>
    </div>
@endsection

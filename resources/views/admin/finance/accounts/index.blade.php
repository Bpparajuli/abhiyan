@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Bank Accounts</h1>
        <a href="{{ route('admin.finance.accounts.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Add Account
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow p-6 text-white">
            <div class="text-sm opacity-90">Total Balance</div>
            <div class="text-3xl font-bold">${{ number_format($totalBalance, 2) }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($accounts as $account)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $account->name }}</h3>
                            @if ($account->bank_name)
                                <p class="text-sm text-gray-500">{{ $account->bank_name }}</p>
                            @endif
                            @if ($account->account_number)
                                <p class="text-xs text-gray-400 mt-1">Account: {{ $account->account_number }}</p>
                            @endif
                        </div>
                        <span
                            class="px-2 py-1 text-xs rounded-full {{ $account->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $account->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                    <div class="mt-4">
                        <div class="text-2xl font-bold text-gray-900">${{ number_format($account->balance, 2) }}</div>
                        <div class="text-sm text-gray-500">{{ $account->currency }}</div>
                    </div>
                    <div class="mt-4 flex justify-end space-x-2">
                        <a href="{{ route('admin.finance.accounts.edit', $account) }}"
                            class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</a>
                        <form action="{{ route('admin.finance.accounts.destroy', $account) }}" method="POST"
                            class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm"
                                onclick="return confirm('Delete this account?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection

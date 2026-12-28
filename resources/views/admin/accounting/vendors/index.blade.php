@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Vendors &amp; Suppliers</h1>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left">Vendor</th>
                        <th class="px-5 py-3 text-left">Type</th>
                        <th class="px-5 py-3 text-left">Contact</th>
                        <th class="px-5 py-3 text-right">Bills</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($vendors as $vendor)
                        <tr>
                            <td class="px-5 py-3"><div class="font-semibold">{{ $vendor->name }}</div><div class="text-xs text-gray-500">{{ $vendor->vendor_code }}</div></td>
                            <td class="px-5 py-3 capitalize">{{ $vendor->type }}</td>
                            <td class="px-5 py-3 text-xs">{{ $vendor->email }}<br>{{ $vendor->phone }}</td>
                            <td class="px-5 py-3 text-right">{{ $vendor->bills_count }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-gray-500">No vendors yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-lg shadow p-6 h-fit">
            <h2 class="text-lg font-semibold mb-4">Add Supplier / Vendor</h2>
            <form method="POST" action="{{ route('admin.accounting.vendors.store') }}" class="space-y-3 text-sm">
                @csrf
                <input name="name" required placeholder="Vendor Name *" class="w-full rounded-md border-gray-300">
                <select name="type" required class="w-full rounded-md border-gray-300">
                    @foreach (['hotel','transport','airline','guide','porter','rental','permit','other'] as $t)
                        <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
                <input name="contact_name" placeholder="Contact Person" class="w-full rounded-md border-gray-300">
                <input name="email" type="email" placeholder="Email" class="w-full rounded-md border-gray-300">
                <input name="phone" placeholder="Phone" class="w-full rounded-md border-gray-300">
                <input name="currency" maxlength="3" value="USD" class="w-full rounded-md border-gray-300 uppercase">
                <input name="payment_terms_days" type="number" value="15" class="w-full rounded-md border-gray-300" placeholder="Terms (days)">
                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">Save Vendor</button>
            </form>
        </div>
    </div>
@endsection

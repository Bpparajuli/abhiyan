@extends('layouts.admin')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Customers (360° CRM)</h1>
            <p class="text-sm text-gray-500">Unified directory of travelers, corporate accounts, and B2B partners.</p>
        </div>
        <a href="{{ route('admin.crm.customers.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 text-sm">+ Add Customer</a>
    </div>

    <form method="GET" class="bg-white rounded-lg shadow p-4 mb-6 grid grid-cols-1 md:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email, phone, code..." class="rounded-md border-gray-300 text-sm">
        <select name="tier" class="rounded-md border-gray-300 text-sm">
            <option value="">All Tiers</option>
            @foreach ($tiers as $tier)
                <option value="{{ $tier->value }}" @selected(request('tier') === $tier->value)>{{ $tier->label() }}</option>
            @endforeach
        </select>
        <select name="assigned_to" class="rounded-md border-gray-300 text-sm">
            <option value="">All Agents</option>
            @foreach ($agents as $agent)
                <option value="{{ $agent->id }}" @selected(request('assigned_to') == $agent->id)>{{ $agent->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-gray-800 text-white rounded-md px-4 py-2 text-sm hover:bg-gray-900">Filter</button>
    </form>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tier</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Bookings / Leads / Quotes</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">LTV</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($customers as $customer)
                    <tr>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.crm.customers.show', $customer) }}" class="font-semibold text-indigo-600 hover:underline">{{ $customer->name }}</a>
                            <div class="text-xs text-gray-500">{{ $customer->customer_code }}@if($customer->company) • {{ $customer->company }}@endif</div>
                        </td>
                        <td class="px-6 py-4">
                            <div>{{ $customer->email ?? '—' }}</div>
                            <div class="text-xs text-gray-500">{{ $customer->phone ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $customer->tier_badge }} uppercase">{{ $customer->tier }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">{{ $customer->bookings_count }} / {{ $customer->leads_count }} / {{ $customer->quotes_count }}</td>
                        <td class="px-6 py-4 text-right font-semibold">${{ number_format((float) $customer->lifetime_value, 2) }}</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('admin.crm.customers.show', $customer) }}" class="text-indigo-600 hover:underline">View</a>
                            <a href="{{ route('admin.crm.customers.edit', $customer) }}" class="text-gray-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">No customers yet. Customers are created automatically when inquiries or bookings arrive.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $customers->links() }}</div>
@endsection

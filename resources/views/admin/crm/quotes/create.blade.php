@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Build New Travel Quote</h1>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-4xl" x-data="{
        items: [{ type: 'package', name: {{ json_encode($lead?->destination ? $lead->destination . ' Package' : '') }}, quantity: {{ (int) ($lead?->travelers ?? 1) }}, price: {{ (float) ($lead && $lead->travelers > 0 ? round($lead->estimated_value / $lead->travelers, 2) : 0) }} }],
        taxRate: {{ json_encode($defaultTaxRate) }},
        discount: 0,
        subtotal() { return this.items.reduce((s, i) => s + ((parseFloat(i.quantity) || 0) * (parseFloat(i.price) || 0)), 0); },
        tax() { return this.subtotal() * (parseFloat(this.taxRate) || 0); },
        total() { return Math.max(0, this.subtotal() + this.tax() - (parseFloat(this.discount) || 0)); }
    }">
        <form method="POST" action="{{ route('admin.crm.quotes.store') }}" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Quote Title *</label>
                    <input type="text" name="title" value="{{ old('title', $lead?->title) }}" required placeholder="e.g., Custom Annapurna Trek Proposal" class="mt-1 w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Lead (optional)</label>
                    <select name="lead_id" class="mt-1 w-full rounded-md border-gray-300">
                        <option value="">None</option>
                        @foreach ($leads as $l)
                            <option value="{{ $l->id }}" @selected(old('lead_id', $lead?->id) == $l->id)>#{{ $l->lead_number }} — {{ $l->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Customer (optional)</label>
                    <select name="customer_id" class="mt-1 w-full rounded-md border-gray-300">
                        <option value="">Auto-link / Create</option>
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}" @selected(old('customer_id', $customer?->id) == $c->id)>{{ $c->name }} ({{ $c->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Customer Name *</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name', $customer?->name ?? $lead?->name) }}" required class="mt-1 w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Customer Email *</label>
                    <input type="email" name="customer_email" value="{{ old('customer_email', $customer?->email ?? $lead?->email) }}" required class="mt-1 w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Customer Phone</label>
                    <input type="text" name="customer_phone" value="{{ old('customer_phone', $customer?->phone ?? $lead?->phone) }}" class="mt-1 w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Travelers *</label>
                    <input type="number" name="travelers" min="1" value="{{ old('travelers', $lead?->travelers ?? 1) }}" required class="mt-1 w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Start Date</label>
                    <input type="date" name="travel_start_date" value="{{ old('travel_start_date', optional($lead?->travel_start_date)->format('Y-m-d')) }}" class="mt-1 w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">End Date</label>
                    <input type="date" name="travel_end_date" value="{{ old('travel_end_date', optional($lead?->travel_end_date)->format('Y-m-d')) }}" class="mt-1 w-full rounded-md border-gray-300">
                </div>
            </div>

            <!-- Line Items -->
            <div class="border-t pt-4">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-lg font-semibold">Line Items</h2>
                    <button type="button" @click="items.push({ type: 'service', name: '', quantity: 1, price: 0 })" class="text-sm text-indigo-600 font-medium hover:underline">+ Add Item</button>
                </div>
                <div class="space-y-3">
                    <template x-for="(item, idx) in items" :key="idx">
                        <div class="grid grid-cols-12 gap-2 items-center">
                            <select :name="`items[${idx}][type]`" x-model="item.type" class="col-span-2 rounded-md border-gray-300 text-sm">
                                <option value="package">Package</option>
                                <option value="hotel">Hotel</option>
                                <option value="transport">Transport</option>
                                <option value="guide">Guide</option>
                                <option value="rental">Rental</option>
                                <option value="service">Custom</option>
                            </select>
                            <input type="text" :name="`items[${idx}][name]`" x-model="item.name" required placeholder="Description" class="col-span-5 rounded-md border-gray-300 text-sm">
                            <input type="number" :name="`items[${idx}][quantity]`" x-model="item.quantity" min="1" required class="col-span-2 rounded-md border-gray-300 text-sm">
                            <input type="number" :name="`items[${idx}][price]`" x-model="item.price" step="0.01" min="0" required class="col-span-2 rounded-md border-gray-300 text-sm">
                            <button type="button" @click="if (items.length > 1) items.splice(idx, 1)" class="col-span-1 text-red-600 text-sm">&times;</button>
                        </div>
                    </template>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 border-t pt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tax Rate (e.g. 0.13 = 13%)</label>
                    <input type="number" name="tax_rate" step="0.0001" min="0" max="1" x-model="taxRate" class="mt-1 w-full rounded-md border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Discount</label>
                    <input type="number" name="discount" step="0.01" min="0" x-model="discount" class="mt-1 w-full rounded-md border-gray-300 text-sm">
                </div>
                <div class="bg-gray-50 rounded-lg p-3 text-sm space-y-1">
                    <div class="flex justify-between"><span>Subtotal</span><span x-text="'$' + subtotal().toFixed(2)"></span></div>
                    <div class="flex justify-between"><span>Tax</span><span x-text="'$' + tax().toFixed(2)"></span></div>
                    <div class="flex justify-between font-bold text-base text-indigo-700 border-t pt-1"><span>Total</span><span x-text="'$' + total().toFixed(2)"></span></div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Inclusions</label>
                    <textarea name="inclusions" rows="3" class="mt-1 w-full rounded-md border-gray-300 text-sm">{{ old('inclusions') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Exclusions</label>
                    <textarea name="exclusions" rows="3" class="mt-1 w-full rounded-md border-gray-300 text-sm">{{ old('exclusions') }}</textarea>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Notes</label>
                <textarea name="notes" rows="2" class="mt-1 w-full rounded-md border-gray-300 text-sm">{{ old('notes') }}</textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.crm.quotes.index') }}" class="px-4 py-2 border rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Create Quote</button>
            </div>
        </form>
    </div>
@endsection

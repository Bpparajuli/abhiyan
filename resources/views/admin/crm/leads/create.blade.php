@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Create Lead</h1>
    </div>
    <div class="bg-white rounded-lg shadow p-6 max-w-3xl">
        <form method="POST" action="{{ route('admin.crm.leads.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Lead Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g., Everest Base Camp for 4 pax" class="mt-1 w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Contact Name *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="mt-1 w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="mt-1 w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Destination</label>
                    <input type="text" name="destination" value="{{ old('destination') }}" class="mt-1 w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Travelers *</label>
                    <input type="number" name="travelers" min="1" value="{{ old('travelers', 1) }}" required class="mt-1 w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Estimated Value (USD)</label>
                    <input type="number" name="estimated_value" step="0.01" min="0" value="{{ old('estimated_value', 0) }}" class="mt-1 w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Stage *</label>
                    <select name="status" required class="mt-1 w-full rounded-md border-gray-300">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected(old('status', 'new') === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Source *</label>
                    <select name="source" required class="mt-1 w-full rounded-md border-gray-300">
                        @foreach (['website', 'contact_form', 'calculator', 'whatsapp', 'referral', 'phone', 'walk_in', 'social', 'other'] as $src)
                            <option value="{{ $src }}" @selected(old('source', 'website') === $src)>{{ ucfirst(str_replace('_', ' ', $src)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Existing Customer</label>
                    <select name="customer_id" class="mt-1 w-full rounded-md border-gray-300">
                        <option value="">Auto-link / Create</option>
                        @foreach ($customers as $c)
                            <option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>{{ $c->name }} ({{ $c->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Assigned Agent</label>
                    <select name="assigned_to" class="mt-1 w-full rounded-md border-gray-300">
                        <option value="">Unassigned</option>
                        @foreach ($agents as $agent)
                            <option value="{{ $agent->id }}" @selected(old('assigned_to') == $agent->id)>{{ $agent->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Notes</label>
                <textarea name="notes" rows="3" class="mt-1 w-full rounded-md border-gray-300">{{ old('notes') }}</textarea>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.crm.leads.index') }}" class="px-4 py-2 border rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Create Lead</button>
            </div>
        </form>
    </div>
@endsection

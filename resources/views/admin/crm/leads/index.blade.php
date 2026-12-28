@extends('layouts.admin')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">CRM Leads</h1>
            <p class="text-sm text-gray-500">Open Pipeline Value: <strong class="text-indigo-600">${{ number_format($pipelineValue, 2) }}</strong></p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.crm.leads.pipeline') }}" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm hover:bg-gray-900">Pipeline Board</a>
            <a href="{{ route('admin.crm.leads.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">+ New Lead</a>
        </div>
    </div>

    <form method="GET" class="bg-white rounded-lg shadow p-4 mb-6 grid grid-cols-1 md:grid-cols-4 gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search lead #, title, destination..." class="rounded-md border-gray-300 text-sm">
        <select name="status" class="rounded-md border-gray-300 text-sm">
            <option value="">All Stages</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lead</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stage</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Source</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Est. Value</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($leads as $lead)
                    <tr>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.crm.leads.show', $lead) }}" class="font-semibold text-indigo-600 hover:underline">{{ $lead->title }}</a>
                            <div class="text-xs text-gray-500">{{ $lead->lead_number }}@if($lead->destination) • {{ $lead->destination }}@endif</div>
                        </td>
                        <td class="px-6 py-4">
                            <div>{{ $lead->name }}</div>
                            <div class="text-xs text-gray-500">{{ $lead->email ?? $lead->phone }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $lead->status_badge }}">{{ $lead->status_label }}</span>
                        </td>
                        <td class="px-6 py-4 text-xs text-gray-600 capitalize">{{ str_replace('_', ' ', $lead->source) }}</td>
                        <td class="px-6 py-4 text-right font-semibold">{{ $lead->currency }} {{ number_format((float) $lead->estimated_value, 2) }}</td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('admin.crm.leads.show', $lead) }}" class="text-indigo-600 hover:underline">Open</a>
                            <a href="{{ route('admin.crm.quotes.create', ['lead_id' => $lead->id]) }}" class="text-emerald-600 hover:underline">Quote</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">No leads yet. Contact forms, photo inquiries, and calculator quote requests appear here automatically.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $leads->links() }}</div>
@endsection

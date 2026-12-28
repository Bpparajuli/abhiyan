@extends('layouts.admin')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Sales Pipeline Board</h1>
        <div class="flex gap-2">
            <a href="{{ route('admin.crm.leads.index') }}" class="border px-4 py-2 rounded-lg text-sm hover:bg-gray-50">List View</a>
            <a href="{{ route('admin.crm.leads.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">+ New Lead</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 2xl:grid-cols-7 gap-4 overflow-x-auto pb-4">
        @foreach ($statuses as $status)
            @php $colLeads = $columns[$status->value] ?? collect(); @endphp
            <div class="bg-gray-50 rounded-lg border p-3 min-w-[240px]">
                <div class="flex justify-between items-center mb-3">
                    <h2 class="text-xs font-bold uppercase text-gray-700">{{ $status->label() }}</h2>
                    <span class="text-xs bg-white px-2 py-0.5 rounded-full border font-semibold">{{ $colLeads->count() }}</span>
                </div>
                <p class="text-xs text-gray-500 mb-3">${{ number_format((float) $colLeads->sum('estimated_value'), 2) }}</p>
                <div class="space-y-2">
                    @forelse ($colLeads as $lead)
                        <div class="bg-white rounded shadow-sm p-3 border text-xs space-y-1.5">
                            <a href="{{ route('admin.crm.leads.show', $lead) }}" class="font-semibold text-gray-900 hover:text-indigo-600 block">{{ $lead->title }}</a>
                            <div class="text-gray-500">{{ $lead->name }}</div>
                            <div class="font-semibold text-indigo-700">{{ $lead->currency }} {{ number_format((float) $lead->estimated_value, 2) }}</div>
                            <form method="POST" action="{{ route('admin.crm.leads.update-status', $lead) }}" class="pt-1">
                                @csrf
                                <select name="status" onchange="this.form.submit()" class="w-full rounded border-gray-200 text-xs py-1">
                                    @foreach ($statuses as $opt)
                                        <option value="{{ $opt->value }}" @selected($lead->status === $opt->value)>{{ $opt->label() }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    @empty
                        <p class="text-xs text-gray-400 italic py-4 text-center">No leads</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </div>
@endsection

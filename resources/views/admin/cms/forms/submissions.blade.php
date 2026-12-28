@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Submissions — {{ $form->name }}</h1>
        <a href="{{ route('admin.cms.forms.index') }}" class="text-indigo-600 hover:underline text-sm">← Back to Forms</a>
    </div>
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr><th class="px-5 py-3 text-left">Date</th><th class="px-5 py-3 text-left">Data</th><th class="px-5 py-3 text-left">CRM Lead</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($submissions as $sub)
                    <tr>
                        <td class="px-5 py-3 text-xs text-gray-500">{{ $sub->created_at->format('M d, Y H:i') }}</td>
                        <td class="px-5 py-3 text-xs">@foreach (($sub->data ?? []) as $k => $v)<div><strong>{{ ucfirst($k) }}:</strong> {{ $v }}</div>@endforeach</td>
                        <td class="px-5 py-3">@if($sub->lead)<a href="{{ route('admin.crm.leads.show', $sub->lead) }}" class="text-indigo-600 hover:underline">#{{ $sub->lead->lead_number }}</a>@else—@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-5 py-6 text-center text-gray-500">No submissions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@extends('layouts.admin')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $lead->title }}</h1>
            <p class="text-sm text-gray-500">
                {{ $lead->lead_number }} •
                <span class="px-2 py-0.5 rounded-full text-xs {{ $lead->status_badge }}">{{ $lead->status_label }}</span>
                • Source: {{ ucfirst(str_replace('_', ' ', $lead->source)) }}
            </p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.crm.quotes.create', ['lead_id' => $lead->id]) }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-emerald-700">+ Build Quote</a>
            <a href="{{ route('admin.crm.leads.edit', $lead) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">Edit</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6 grid grid-cols-2 gap-4 text-sm">
                <div><span class="text-gray-500 block">Contact Name</span><strong>{{ $lead->name }}</strong></div>
                <div><span class="text-gray-500 block">Email</span><strong>{{ $lead->email ?? '—' }}</strong></div>
                <div><span class="text-gray-500 block">Phone</span><strong>{{ $lead->phone ?? '—' }}</strong></div>
                <div><span class="text-gray-500 block">Destination</span><strong>{{ $lead->destination ?? '—' }}</strong></div>
                <div><span class="text-gray-500 block">Travelers</span><strong>{{ $lead->travelers }}</strong></div>
                <div><span class="text-gray-500 block">Estimated Value</span><strong>{{ $lead->currency }} {{ number_format((float) $lead->estimated_value, 2) }}</strong></div>
                @if ($lead->customer)
                    <div class="col-span-2 border-t pt-3">
                        Linked Customer: <a href="{{ route('admin.crm.customers.show', $lead->customer) }}" class="text-indigo-600 font-semibold hover:underline">{{ $lead->customer->name }} ({{ $lead->customer->customer_code }})</a>
                    </div>
                @endif
                @if ($lead->notes)
                    <div class="col-span-2 border-t pt-3">
                        <span class="text-gray-500 block mb-1">Inquiry Notes</span>
                        <p class="whitespace-pre-line text-gray-800">{{ $lead->notes }}</p>
                    </div>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Quotes ({{ $lead->quotes->count() }})</h2>
                <div class="space-y-2 text-sm">
                    @forelse ($lead->quotes as $quote)
                        <div class="flex justify-between items-center border rounded p-3">
                            <div>
                                <a href="{{ route('admin.crm.quotes.show', $quote) }}" class="font-semibold text-indigo-600 hover:underline">#{{ $quote->quote_number }} — {{ $quote->title }}</a>
                                <span class="ml-2 px-2 py-0.5 rounded-full text-xs {{ $quote->status_badge }}">{{ ucfirst($quote->status) }}</span>
                            </div>
                            <span class="font-semibold">{{ $quote->currency }} {{ number_format((float) $quote->total_amount, 2) }}</span>
                        </div>
                    @empty
                        <p class="text-gray-500">No quotes yet. Click "+ Build Quote" to create a proposal.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-3">Update Stage</h2>
                <form method="POST" action="{{ route('admin.crm.leads.update-status', $lead) }}" class="space-y-3">
                    @csrf
                    <select name="status" class="w-full rounded-md border-gray-300 text-sm">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($lead->status === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="w-full bg-gray-800 text-white py-2 rounded-md text-sm hover:bg-gray-900">Save Stage</button>
                </form>
                @if ($lead->convertedBooking)
                    <p class="mt-3 text-xs text-emerald-700">Converted to <a href="{{ route('admin.bookings.show', $lead->convertedBooking) }}" class="underline font-semibold">Booking #{{ $lead->convertedBooking->booking_number }}</a></p>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-3">Log Activity</h2>
                <form method="POST" action="{{ route('admin.crm.leads.activities.store', $lead) }}" class="space-y-3 mb-4">
                    @csrf
                    <select name="type" class="w-full rounded-md border-gray-300 text-sm">
                        <option value="note">Note</option>
                        <option value="call">Call</option>
                        <option value="whatsapp">WhatsApp</option>
                        <option value="email">Email</option>
                        <option value="meeting">Meeting</option>
                    </select>
                    <input type="text" name="title" placeholder="Summary *" required class="w-full rounded-md border-gray-300 text-sm">
                    <textarea name="description" rows="2" placeholder="Details..." class="w-full rounded-md border-gray-300 text-sm"></textarea>
                    <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md text-sm hover:bg-indigo-700">Log</button>
                </form>
                <div class="space-y-3 text-sm border-t pt-4">
                    @forelse ($lead->activities as $activity)
                        <div class="border-l-2 border-indigo-400 pl-3">
                            <p class="font-medium">{{ $activity->title }}</p>
                            @if ($activity->description)<p class="text-xs text-gray-600">{{ $activity->description }}</p>@endif
                            <p class="text-xs text-gray-400">{{ $activity->performed_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-gray-500">No activities yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

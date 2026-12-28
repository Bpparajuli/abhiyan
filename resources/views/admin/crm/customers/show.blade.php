@extends('layouts.admin')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $customer->name }}</h1>
            <p class="text-sm text-gray-500">
                {{ $customer->customer_code }} •
                <span class="px-2 py-0.5 rounded-full text-xs {{ $customer->tier_badge }} uppercase">{{ $customer->tier }}</span>
                • Lifetime Value: <strong class="text-gray-900">${{ number_format((float) $customer->lifetime_value, 2) }}</strong>
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.crm.quotes.create', ['customer_id' => $customer->id]) }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-emerald-700">+ New Quote</a>
            <a href="{{ route('admin.crm.customers.edit', $customer) }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">Edit Profile</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Bookings ({{ $customer->bookings->count() }})</h2>
                <div class="space-y-2 text-sm">
                    @forelse ($customer->bookings as $booking)
                        <div class="flex justify-between items-center border rounded p-3">
                            <div>
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="font-semibold text-indigo-600 hover:underline">#{{ $booking->booking_number }}</a>
                                <span class="ml-2 px-2 py-0.5 rounded-full text-xs {{ $booking->status_badge }}">{{ ucfirst($booking->status) }}</span>
                                <div class="text-xs text-gray-500">{{ optional($booking->travel_start_date)->format('M d, Y') }} – {{ optional($booking->travel_end_date)->format('M d, Y') }}</div>
                            </div>
                            <span class="font-semibold">{{ $booking->currency }} {{ number_format((float) $booking->total_amount, 2) }}</span>
                        </div>
                    @empty
                        <p class="text-gray-500">No bookings yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Quotes ({{ $customer->quotes->count() }}) &amp; Leads ({{ $customer->leads->count() }})</h2>
                <div class="space-y-2 text-sm">
                    @foreach ($customer->quotes as $quote)
                        <div class="flex justify-between items-center border rounded p-3">
                            <div>
                                <a href="{{ route('admin.crm.quotes.show', $quote) }}" class="font-semibold text-indigo-600 hover:underline">Quote #{{ $quote->quote_number }}</a>
                                <span class="ml-2 px-2 py-0.5 rounded-full text-xs {{ $quote->status_badge }}">{{ ucfirst($quote->status) }}</span>
                                <div class="text-xs text-gray-500">{{ $quote->title }}</div>
                            </div>
                            <span class="font-semibold">{{ $quote->currency }} {{ number_format((float) $quote->total_amount, 2) }}</span>
                        </div>
                    @endforeach
                    @foreach ($customer->leads as $lead)
                        <div class="flex justify-between items-center border rounded p-3 bg-gray-50">
                            <div>
                                <a href="{{ route('admin.crm.leads.show', $lead) }}" class="font-semibold text-gray-800 hover:text-indigo-600">Lead #{{ $lead->lead_number }} — {{ $lead->title }}</a>
                                <span class="ml-2 px-2 py-0.5 rounded-full text-xs {{ $lead->status_badge }}">{{ $lead->status_label }}</span>
                            </div>
                            <span class="text-gray-600">${{ number_format((float) $lead->estimated_value, 2) }}</span>
                        </div>
                    @endforeach
                    @if ($customer->quotes->isEmpty() && $customer->leads->isEmpty())
                        <p class="text-gray-500">No leads or quotes linked.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6 text-sm space-y-2">
                <h2 class="text-lg font-semibold mb-3">Contact &amp; Travel Details</h2>
                <p><strong>Email:</strong> {{ $customer->email ?? '—' }}</p>
                <p><strong>Phone:</strong> {{ $customer->phone ?? '—' }}</p>
                <p><strong>Company:</strong> {{ $customer->company ?? '—' }}</p>
                <p><strong>Nationality:</strong> {{ $customer->nationality ?? '—' }}</p>
                <p><strong>Passport:</strong> {{ $customer->passport_number ?? '—' }} @if($customer->passport_expiry)(Exp: {{ $customer->passport_expiry->format('M d, Y') }})@endif</p>
                <p><strong>Agent:</strong> {{ $customer->assignedAgent?->name ?? 'Unassigned' }}</p>
                <p><strong>Source:</strong> {{ ucfirst(str_replace('_', ' ', $customer->source)) }}</p>
                @if ($customer->notes)
                    <p class="pt-2 border-t text-gray-700">{{ $customer->notes }}</p>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-3">Log Activity</h2>
                <form method="POST" action="{{ route('admin.crm.customers.activities.store', $customer) }}" class="space-y-3 mb-4">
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
                    <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md text-sm hover:bg-indigo-700">Save Activity</button>
                </form>

                <div class="space-y-3 text-sm border-t pt-4">
                    @forelse ($customer->activities as $activity)
                        <div class="border-l-2 border-indigo-400 pl-3">
                            <p class="font-medium">{{ $activity->title }} <span class="text-xs text-gray-400 uppercase">({{ $activity->type }})</span></p>
                            @if ($activity->description)
                                <p class="text-xs text-gray-600">{{ $activity->description }}</p>
                            @endif
                            <p class="text-xs text-gray-400">{{ $activity->performed_at->diffForHumans() }} @if($activity->user)by {{ $activity->user->name }}@endif</p>
                        </div>
                    @empty
                        <p class="text-xs text-gray-500">No activities logged yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

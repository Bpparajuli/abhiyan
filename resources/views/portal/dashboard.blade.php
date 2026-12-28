@extends('layouts.app')

@section('title', 'My Traveler Portal')

@section('content')
    <div class="bg-gray-100 min-h-screen py-10">
        <div class="container mx-auto px-4 max-w-6xl space-y-6">
            <div class="flex flex-wrap justify-between items-center gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Welcome, {{ $user->name }}</h1>
                    <p class="text-sm text-gray-500">Customer Code: {{ $customer->customer_code }} • Manage your trips, quotes, invoices, and passport details.</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="border px-4 py-2 rounded-lg text-sm hover:bg-white">Logout</button></form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div class="bg-white rounded-lg shadow p-5"><p class="text-gray-500">My Bookings</p><p class="text-3xl font-bold text-indigo-600">{{ $bookings->count() }}</p></div>
                <div class="bg-white rounded-lg shadow p-5"><p class="text-gray-500">Open Quotes</p><p class="text-3xl font-bold text-emerald-600">{{ $quotes->count() }}</p></div>
                <div class="bg-white rounded-lg shadow p-5"><p class="text-gray-500">Invoices</p><p class="text-3xl font-bold text-gray-800">{{ $invoices->count() }}</p></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold mb-3">My Bookings</h2>
                        <div class="space-y-2 text-sm">
                            @forelse ($bookings as $booking)
                                <div class="flex justify-between items-center border rounded p-3">
                                    <div>
                                        <span class="font-mono font-semibold">#{{ $booking->booking_number }}</span>
                                        <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ $booking->status_badge }}">{{ ucfirst($booking->status) }}</span>
                                        <div class="text-xs text-gray-500">{{ optional($booking->travel_start_date)->format('M d, Y') }} – {{ optional($booking->travel_end_date)->format('M d, Y') }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-semibold">{{ $booking->currency }} {{ number_format((float) $booking->total_amount, 2) }}</div>
                                        <div class="text-xs {{ (float) $booking->due_amount > 0 ? 'text-red-600' : 'text-green-600' }}">Due: {{ number_format((float) $booking->due_amount, 2) }}</div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500">No bookings yet. <a href="{{ route('packages.index') }}" class="text-indigo-600 hover:underline">Browse packages</a>.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold mb-3">My Quotes</h2>
                        <div class="space-y-2 text-sm">
                            @forelse ($quotes as $quote)
                                <div class="flex justify-between items-center border rounded p-3">
                                    <div>
                                        <a href="{{ route('quotes.public', $quote->share_token) }}" class="font-semibold text-indigo-600 hover:underline">#{{ $quote->quote_number }} — {{ $quote->title }}</a>
                                        <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ $quote->status_badge }}">{{ ucfirst($quote->status) }}</span>
                                    </div>
                                    <span class="font-semibold">{{ $quote->currency }} {{ number_format((float) $quote->total_amount, 2) }}</span>
                                </div>
                            @empty
                                <p class="text-gray-500">No custom quotes yet.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6 h-fit">
                    <h2 class="text-lg font-semibold mb-4">Traveler Profile &amp; Passport</h2>
                    <form method="POST" action="{{ route('portal.profile.update') }}" class="space-y-3 text-sm">
                        @csrf @method('PUT')
                        <div><label class="block text-gray-600 mb-1">Full Name</label><input name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-md border-gray-300"></div>
                        <div><label class="block text-gray-600 mb-1">Phone</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="w-full rounded-md border-gray-300"></div>
                        <div><label class="block text-gray-600 mb-1">Nationality</label><input name="nationality" value="{{ old('nationality', $customer->nationality) }}" class="w-full rounded-md border-gray-300"></div>
                        <div><label class="block text-gray-600 mb-1">Passport Number</label><input name="passport_number" value="{{ old('passport_number', $customer->passport_number) }}" class="w-full rounded-md border-gray-300"></div>
                        <div><label class="block text-gray-600 mb-1">Passport Expiry</label><input type="date" name="passport_expiry" value="{{ old('passport_expiry', optional($customer->passport_expiry)->format('Y-m-d')) }}" class="w-full rounded-md border-gray-300"></div>
                        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">Save Profile</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

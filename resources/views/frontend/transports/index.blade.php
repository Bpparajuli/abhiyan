@extends('layouts.app')

@section('content')
    <div class="bg-brand-offwhite min-h-screen py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">{{ content('transports.title') }}</h1>

            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Transport Type</label>
                        <select name="type" class="w-full rounded-md border-gray-300">
                            <option value="">All Types</option>
                            @foreach ($types as $type)
                                <option value="{{ $type }}" @selected(request('type') == $type)>{{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">From</label>
                        <input type="text" name="from" value="{{ request('from') }}"
                            class="w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">To</label>
                        <input type="text" name="to" value="{{ request('to') }}"
                            class="w-full rounded-md border-gray-300">
                    </div>
                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full bg-brand-primary text-white px-4 py-2 rounded-md hover:bg-brand-accent">Search</button>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 gap-6">
                @foreach ($transports as $transport)
                    <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                        <img src="{{ $transport->featured_image_url }}" alt="{{ $transport->name }}"
                            class="w-full h-48 object-cover" loading="lazy">
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span
                                        class="px-2 py-1 text-xs rounded-full capitalize 
                                @if ($transport->type == 'bus') bg-blue-100 text-blue-800
                                @elseif($transport->type == 'train') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800 @endif">
                                        {{ $transport->type }}
                                    </span>
                                    <h2 class="text-xl font-semibold mt-2">{{ $transport->name }}</h2>
                                    <p class="text-gray-600">{{ $transport->company_name ?? '' }}</p>
                                </div>
                                <div class="text-right">
                                    <span
                                        class="text-2xl font-bold text-brand-accent">${{ number_format($transport->price_per_person) }}</span>
                                    <p class="text-gray-500 text-sm">per person</p>
                                </div>
                            </div>

                            <div class="mt-4 flex justify-between items-center">
                                <div>
                                    <div class="flex items-center space-x-4">
                                        <div>
                                            <span class="text-gray-500">From:</span>
                                            <span class="font-medium">{{ $transport->from_location }}</span>
                                        </div>
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                        <div>
                                            <span class="text-gray-500">To:</span>
                                            <span class="font-medium">{{ $transport->to_location }}</span>
                                        </div>
                                    </div>
                                    @if ($transport->duration_hours)
                                        <p class="text-sm text-gray-500 mt-1">≈ {{ $transport->duration_hours }} hours •
                                            {{ $transport->distance_km }} km</p>
                                    @endif
                                </div>
                                <a href="{{ route('transports.show', $transport->id) }}"
                                    class="bg-brand-primary text-white px-4 py-2 rounded-md hover:bg-brand-accent">View
                                    Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">{{ $transports->links() }}</div>
        </div>
    </div>
@endsection

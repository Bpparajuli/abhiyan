@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">{{ $package->name }}</h1>
            <div class="space-x-2">
                <a href="{{ route('admin.packages.edit', $package) }}"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Edit</a>
                <a href="{{ route('packages.show', $package->slug) }}"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700" target="_blank">View on Site</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Featured Image -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <img src="{{ $package->featured_image_url }}" class="w-full" alt="{{ $package->name }}">
            </div>

            <!-- Description -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Description</h2>
                <div class="prose max-w-none">
                    {!! nl2br(e($package->full_description)) !!}
                </div>
            </div>

            <!-- Itinerary -->
            @if ($package->itinerary)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Itinerary</h2>
                    <div class="space-y-4">
                        @foreach ($package->itinerary as $day)
                            <div class="border-l-4 border-indigo-500 pl-4">
                                <h3 class="font-semibold">Day {{ $day['day'] }}: {{ $day['title'] }}</h3>
                                <p class="text-gray-600 mt-1">{{ $day['description'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Inclusions & Exclusions -->
            <div class="grid grid-cols-2 gap-6">
                @if ($package->inclusions)
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold mb-4 text-green-600">✓ Inclusions</h2>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($package->inclusions as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($package->exclusions)
                    <div class="bg-white rounded-lg shadow p-6">
                        <h2 class="text-lg font-semibold mb-4 text-red-600">✗ Exclusions</h2>
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($package->exclusions as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Package Details</h2>
                <dl class="space-y-3">
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Destination:</dt>
                        <dd class="font-medium">{{ $package->destination }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Duration:</dt>
                        <dd class="font-medium">{{ $package->duration_days }} days / {{ $package->duration_nights }}
                            nights</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Price:</dt>
                        <dd class="font-medium">
                            @if ($package->discount_price)
                                <span class="line-through text-gray-400">${{ number_format($package->price) }}</span>
                                <span class="text-green-600">${{ number_format($package->discount_price) }}</span>
                            @else
                                ${{ number_format($package->price) }}
                            @endif
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Group Size:</dt>
                        <dd class="font-medium">{{ $package->min_group_size }} -
                            {{ $package->max_group_size ?? 'Unlimited' }} people</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Difficulty:</dt>
                        <dd class="font-medium capitalize">{{ $package->difficulty_level ?? 'Not specified' }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Status:</dt>
                        <dd>
                            @if ($package->is_active)
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Inactive</span>
                            @endif
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-600">Created:</dt>
                        <dd class="text-sm">{{ $package->created_at->format('M d, Y') }} by {{ $package->creator->name }}
                        </dd>
                    </div>
                </dl>
            </div>

            @if ($package->best_season)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Best Season</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($package->best_season as $month)
                            <span
                                class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full text-sm">{{ $month }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($package->gallery_images)
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Gallery</h2>
                    <div class="grid grid-cols-3 gap-2">
                        @foreach ($package->gallery_images as $image)
                            <img src="{{ Storage::url($image) }}" class="w-full h-20 object-cover rounded cursor-pointer"
                                onclick="window.open(this.src)">
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

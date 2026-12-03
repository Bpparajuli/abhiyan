@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Menu Manager</h1>
        <a href="{{ route('admin.menus.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Add New Menu</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 gap-6">
        @forelse($menus as $menu)
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold">{{ $menu->name }}</h3>
                        <p class="text-sm text-gray-500">
                            Location: {{ $menu->location ?? 'Not set' }} |
                            Items: {{ $menu->items->count() }} |
                            Status: {!! $menu->is_active ? '<span class="text-green-600">Active</span>' : '<span class="text-red-600">Inactive</span>' !!}
                        </p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('admin.menus.edit', $menu) }}" class="px-3 py-1 bg-indigo-100 text-indigo-700 rounded-md hover:bg-indigo-200 text-sm">Edit Items</a>
                        <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" onsubmit="return confirm('Delete this menu?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="px-3 py-1 bg-red-100 text-red-700 rounded-md hover:bg-red-200 text-sm">Delete</button>
                        </form>
                    </div>
                </div>
                @if($menu->items->count() > 0)
                    <div class="px-6 py-3 bg-gray-50">
                        <div class="flex flex-wrap gap-2">
                            @foreach($menu->items as $item)
                                <span class="px-2 py-1 bg-white border rounded text-sm">
                                    @if($item->icon)<i class="{{ $item->icon }} mr-1"></i>@endif
                                    {{ $item->label }}
                                    @if($item->children->count() > 0)
                                        <span class="text-xs text-gray-400">({{ $item->children->count() }} sub-items)</span>
                                    @endif
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
                No menus created yet. <a href="{{ route('admin.menus.create') }}" class="text-indigo-600 hover:underline">Create one</a>
            </div>
        @endforelse
    </div>
@endsection

@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Add New Menu</h1>
    </div>

    <form method="POST" action="{{ route('admin.menus.store') }}">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Menu Information</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Menu Name *</label>
                            <input type="text" name="name" required value="{{ old('name') }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Location</label>
                            <select name="location" class="mt-1 block w-full rounded-md border-gray-300">
                                <option value="">Select Location</option>
                                <option value="header" @selected(old('location') == 'header')>Header (Main Navigation)</option>
                                <option value="footer" @selected(old('location') == 'footer')>Footer</option>
                                <option value="sidebar" @selected(old('location') == 'sidebar')>Sidebar</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" rows="2" class="mt-1 block w-full rounded-md border-gray-300">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Status</h2>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded">
                        <span class="ml-2">Active</span>
                    </label>
                </div>
            </div>
        </div>
        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.menus.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Create Menu</button>
        </div>
    </form>
@endsection

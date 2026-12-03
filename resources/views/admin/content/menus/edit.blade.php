@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Menu: {{ $menu->name }}</h1>
            <a href="{{ route('admin.menus.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm">&larr; Back to Menus</a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.menus.update', $menu) }}" id="menuForm">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Menu Items</h2>
                    <p class="text-sm text-gray-500 mb-4">Add, edit, reorder and organize menu items. Drag to nest as sub-items.</p>
                    <div id="menu-items-container" class="space-y-2">
                        @foreach($menu->allItems->whereNull('parent_id') as $item)
                            @include('admin.content.menus._item', ['item' => $item, 'level' => 0])
                        @endforeach
                    </div>
                    <button type="button" onclick="addMenuItem()" class="mt-4 px-4 py-2 bg-indigo-100 text-indigo-700 rounded-md hover:bg-indigo-200 text-sm">+ Add Menu Item</button>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Menu Settings</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Name</label>
                            <input type="text" name="name" value="{{ $menu->name }}" class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Location</label>
                            <select name="location" class="mt-1 block w-full rounded-md border-gray-300">
                                <option value="">Select Location</option>
                                <option value="header" @selected($menu->location == 'header')>Header (Main Navigation)</option>
                                <option value="footer" @selected($menu->location == 'footer')>Footer</option>
                                <option value="sidebar" @selected($menu->location == 'sidebar')>Sidebar</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" rows="2" class="mt-1 block w-full rounded-md border-gray-300">{{ $menu->description }}</textarea>
                        </div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" @checked($menu->is_active) class="rounded">
                            <span class="ml-2">Active</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.menus.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Save Menu</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    let itemCounter = {{ $menu->allItems->count() }};
    const availableRoutes = @json($routes);

    function addMenuItem(containerId = null) {
        itemCounter++;
        const container = containerId
            ? document.getElementById(containerId).querySelector('.children-container')
            : document.getElementById('menu-items-container');

        if (!container) return;

        const itemHtml = createMenuItemHtml(itemCounter);
        const div = document.createElement('div');
        div.innerHTML = itemHtml;
        container.appendChild(div.firstElementChild);
        updateIndicators();
    }

    function createMenuItemHtml(counter, data = {}) {
        return `
        <div class="menu-item bg-gray-50 border border-gray-200 rounded-lg p-4 space-y-3" data-item-id="${data.id || ''}">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2 flex-1">
                    <span class="cursor-move text-gray-400"><i class="fas fa-grip-vertical"></i></span>
                    <input type="hidden" name="items[${counter}][id]" value="${data.id || ''}">
                    <input type="text" name="items[${counter}][label]" placeholder="Menu Label" value="${data.label || ''}"
                        class="flex-1 rounded-md border-gray-300 text-sm" required>
                    <button type="button" onclick="toggleItemDetails(this)" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-cog"></i>
                    </button>
                    <button type="button" onclick="this.closest('.menu-item').remove(); updateIndicators();" class="text-red-500 hover:text-red-700">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
            <div class="item-details hidden space-y-3 pl-6 border-l-2 border-gray-200">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600">URL (custom)</label>
                        <input type="text" name="items[${counter}][url]" placeholder="/custom-url" value="${data.url || ''}"
                            class="w-full rounded-md border-gray-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600">Route</label>
                        <select name="items[${counter}][route]" class="w-full rounded-md border-gray-300 text-sm" onchange="toggleRouteParams(this)">
                            <option value="">-- Select Route --</option>
                            ${Object.entries(availableRoutes).map(([route, label]) =>
                                `<option value="${route}" ${data.route === route ? 'selected' : ''}>${label}</option>`
                            ).join('')}
                        </select>
                    </div>
                </div>
                <div class="route-params-field ${data.route ? '' : 'hidden'}">
                    <label class="block text-xs font-medium text-gray-600">Route Parameters (JSON)</label>
                    <input type="text" name="items[${counter}][route_params]" placeholder='{"slug": "everest-base-camp"}' value="${data.route_params ? JSON.stringify(data.route_params) : ''}"
                        class="w-full rounded-md border-gray-300 text-sm font-mono">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-600">Icon (Font Awesome class)</label>
                        <input type="text" name="items[${counter}][icon]" placeholder="fas fa-globe" value="${data.icon || ''}"
                            class="w-full rounded-md border-gray-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600">Target</label>
                        <select name="items[${counter}][target]" class="w-full rounded-md border-gray-300 text-sm">
                            <option value="_self" ${data.target === '_self' ? 'selected' : ''}>Same Tab</option>
                            <option value="_blank" ${data.target === '_blank' ? 'selected' : ''}>New Tab</option>
                        </select>
                    </div>
                </div>
                <label class="flex items-center text-sm">
                    <input type="checkbox" name="items[${counter}][is_active]" value="1" ${data.is_active !== false ? 'checked' : ''} class="rounded">
                    <span class="ml-2">Active</span>
                </label>
            </div>
            <div class="children-container space-y-2 pl-6 border-l-2 border-gray-200">
                ${data.children ? data.children.map(child => createSubMenuItemHtml(counter, child)).join('') : ''}
            </div>
            <button type="button" onclick="addSubMenuItem(this)" class="text-xs text-indigo-600 hover:text-indigo-800 ml-6">
                + Add Sub Item
            </button>
        </div>`;
    }

    function createSubMenuItemHtml(parentCounter, data = {}) {
        itemCounter++;
        const c = itemCounter;
        return `
        <div class="menu-item bg-white border border-gray-100 rounded p-3 space-y-2" data-item-id="${data.id || ''}">
            <div class="flex items-center gap-2">
                <span class="cursor-move text-gray-400 text-xs"><i class="fas fa-grip-vertical"></i></span>
                <input type="hidden" name="items[${parentCounter}][children][${c}][id]" value="${data.id || ''}">
                <input type="text" name="items[${parentCounter}][children][${c}][label]" placeholder="Sub Item Label" value="${data.label || ''}"
                    class="flex-1 rounded-md border-gray-300 text-sm" required>
                <button type="button" onclick="toggleItemDetails(this)" class="text-gray-500 hover:text-gray-700 text-xs">
                    <i class="fas fa-cog"></i>
                </button>
                <button type="button" onclick="this.closest('.menu-item').remove()" class="text-red-500 hover:text-red-700 text-xs">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="item-details hidden space-y-2 pl-4">
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-gray-600">URL</label>
                        <input type="text" name="items[${parentCounter}][children][${c}][url]" placeholder="/url" value="${data.url || ''}" class="w-full rounded-md border-gray-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600">Route</label>
                        <select name="items[${parentCounter}][children][${c}][route]" class="w-full rounded-md border-gray-300 text-xs">
                            <option value="">-- Select --</option>
                            ${Object.entries(availableRoutes).map(([route, label]) =>
                                `<option value="${route}" ${data.route === route ? 'selected' : ''}>${label}</option>`
                            ).join('')}
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600">Icon</label>
                    <input type="text" name="items[${parentCounter}][children][${c}][icon]" placeholder="fas fa-icon" value="${data.icon || ''}" class="w-full rounded-md border-gray-300 text-xs">
                </div>
                <label class="flex items-center text-xs">
                    <input type="checkbox" name="items[${parentCounter}][children][${c}][is_active]" value="1" ${data.is_active !== false ? 'checked' : ''} class="rounded">
                    <span class="ml-2">Active</span>
                </label>
            </div>
        </div>`;
    }

    function toggleItemDetails(btn) {
        const details = btn.closest('.menu-item').querySelector('.item-details');
        details.classList.toggle('hidden');
    }

    function addSubMenuItem(btn) {
        const container = btn.closest('.menu-item').querySelector('.children-container');
        itemCounter++;
        const parentInput = btn.closest('.menu-item').querySelector('input[name$="[id]"]');
        const parentName = parentInput ? parentInput.name.replace('[id]', '') : '';
        const html = createSubMenuItemHtml(itemCounter, {});
        const div = document.createElement('div');
        div.innerHTML = html;
        container.appendChild(div.firstElementChild);
    }

    function toggleRouteParams(select) {
        const paramsField = select.closest('.item-details').querySelector('.route-params-field');
        paramsField.classList.toggle('hidden', !select.value);
    }

    function updateIndicators() {
        const items = document.querySelectorAll('#menu-items-container > .menu-item');
        // Simple re-indexing could go here with sortable library
    }

    // Enable drag and drop sortable
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Sortable !== 'undefined') {
            Sortable.create(document.getElementById('menu-items-container'), {
                handle: '.cursor-move',
                animation: 150,
            });
        }
    });

    // Load existing items
    document.addEventListener('DOMContentLoaded', function() {
        @foreach($menu->allItems->whereNull('parent_id') as $item)
            // Items already rendered via backend
        @endforeach
    });
</script>
@endpush

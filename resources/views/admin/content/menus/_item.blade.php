@php
    $counter = $item->id;
    $prefix = 'items[' . $counter . ']';
@endphp
<div class="menu-item bg-gray-50 border border-gray-200 rounded-lg p-4 space-y-3" data-item-id="{{ $item->id }}">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2 flex-1">
            <span class="cursor-move text-gray-400"><i class="fas fa-grip-vertical"></i></span>
            <input type="hidden" name="{{ $prefix }}[id]" value="{{ $item->id }}">
            <input type="text" name="{{ $prefix }}[label]" placeholder="Menu Label" value="{{ $item->label }}"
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
                <input type="text" name="{{ $prefix }}[url]" placeholder="/custom-url" value="{{ $item->url ?? '' }}"
                    class="w-full rounded-md border-gray-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600">Route</label>
                <select name="{{ $prefix }}[route]" class="w-full rounded-md border-gray-300 text-sm" onchange="toggleRouteParams(this)">
                    <option value="">-- Select Route --</option>
                    @foreach($routes ?? [] as $route => $label)
                        <option value="{{ $route }}" {{ $item->route === $route ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="route-params-field {{ $item->route ? '' : 'hidden' }}">
            <label class="block text-xs font-medium text-gray-600">Route Parameters (JSON)</label>
            <input type="text" name="{{ $prefix }}[route_params]" placeholder='{"slug": "everest-base-camp"}' value="{{ $item->route_params ? json_encode($item->route_params) : '' }}"
                class="w-full rounded-md border-gray-300 text-sm font-mono">
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label class="block text-xs font-medium text-gray-600">Icon (Font Awesome class)</label>
                <input type="text" name="{{ $prefix }}[icon]" placeholder="fas fa-globe" value="{{ $item->icon ?? '' }}"
                    class="w-full rounded-md border-gray-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600">Target</label>
                <select name="{{ $prefix }}[target]" class="w-full rounded-md border-gray-300 text-sm">
                    <option value="_self" {{ $item->target === '_self' ? 'selected' : '' }}>Same Tab</option>
                    <option value="_blank" {{ $item->target === '_blank' ? 'selected' : '' }}>New Tab</option>
                </select>
            </div>
        </div>
        <label class="flex items-center text-sm">
            <input type="checkbox" name="{{ $prefix }}[is_active]" value="1" {{ $item->is_active ? 'checked' : '' }} class="rounded">
            <span class="ml-2">Active</span>
        </label>
    </div>
    <div class="children-container space-y-2 pl-6 border-l-2 border-gray-200">
        @foreach($item->children as $child)
            @include('admin.content.menus._subitem', ['item' => $child, 'parentCounter' => $counter])
        @endforeach
    </div>
    <button type="button" onclick="addSubMenuItem(this)" class="text-xs text-indigo-600 hover:text-indigo-800 ml-6">
        + Add Sub Item
    </button>
</div>

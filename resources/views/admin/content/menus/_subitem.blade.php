@php $sc = $item->id; @endphp
<div class="menu-item bg-white border border-gray-100 rounded p-3 space-y-2" data-item-id="{{ $item->id }}">
    <div class="flex items-center gap-2">
        <span class="cursor-move text-gray-400 text-xs"><i class="fas fa-grip-vertical"></i></span>
        <input type="hidden" name="items[{{ $parentCounter }}][children][{{ $sc }}][id]" value="{{ $item->id }}">
        <input type="text" name="items[{{ $parentCounter }}][children][{{ $sc }}][label]" placeholder="Sub Item Label" value="{{ $item->label }}"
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
                <input type="text" name="items[{{ $parentCounter }}][children][{{ $sc }}][url]" placeholder="/url" value="{{ $item->url ?? '' }}" class="w-full rounded-md border-gray-300 text-xs">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600">Route</label>
                <select name="items[{{ $parentCounter }}][children][{{ $sc }}][route]" class="w-full rounded-md border-gray-300 text-xs">
                    <option value="">-- Select --</option>
                    @foreach($routes ?? [] as $route => $label)
                        <option value="{{ $route }}" {{ $item->route === $route ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600">Icon</label>
            <input type="text" name="items[{{ $parentCounter }}][children][{{ $sc }}][icon]" placeholder="fas fa-icon" value="{{ $item->icon ?? '' }}" class="w-full rounded-md border-gray-300 text-xs">
        </div>
        <label class="flex items-center text-xs">
            <input type="checkbox" name="items[{{ $parentCounter }}][children][{{ $sc }}][is_active]" value="1" {{ $item->is_active ? 'checked' : '' }} class="rounded">
            <span class="ml-2">Active</span>
        </label>
    </div>
</div>

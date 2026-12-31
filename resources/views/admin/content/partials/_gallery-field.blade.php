@php
    $fieldName = $name;
    $isMultiple = (bool) ($multiple ?? false);
    $selectedField = $selectedField ?? ($fieldName . '_selected');
    $currentUrl = $currentUrl ?? null;
    $hint = $hint ?? null;
    $previewClass = $previewClass ?? 'w-full h-32 object-cover rounded border bg-gray-100';
    $fileClass = $fileClass ?? 'mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100';
@endphp

@if ($isMultiple)
    <div x-data="{ picked: [] }" class="space-y-2.5">
        <div class="flex flex-wrap items-center gap-2">
            <button type="button"
                @click="window.cmsPickImages(items => items.forEach(item => { if (!picked.some(p => p.path === item.path)) picked.push(item); }))"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 text-indigo-700 border border-indigo-200 rounded-lg text-xs font-semibold hover:bg-indigo-100 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Select from Gallery
            </button>
            <span x-show="picked.length > 0" class="text-xs text-emerald-700 font-medium" x-text="picked.length + ' selected from gallery'"></span>
        </div>

        <div x-show="picked.length > 0" class="grid grid-cols-3 gap-2">
            <template x-for="(item, idx) in picked" :key="item.path">
                <div class="relative rounded-lg overflow-hidden border bg-gray-50">
                    <input type="hidden" name="{{ $selectedField }}[]" :value="item.path">
                    <img :src="item.url" :alt="item.filename" class="w-full h-16 object-cover">
                    <button type="button" @click="picked.splice(idx, 1)"
                        class="absolute top-1 right-1 bg-red-600/90 text-white rounded-full w-5 h-5 text-[11px] leading-none flex items-center justify-center">&times;</button>
                </div>
            </template>
        </div>

        <div>
            <label class="block text-[11px] text-gray-500">Or upload new image(s):</label>
            <input type="file" name="{{ $fieldName }}[]" multiple accept="image/*" class="{{ $fileClass }}">
        </div>

        @if ($hint)
            <p class="text-xs text-gray-500">{{ $hint }}</p>
        @endif
    </div>
@else
    <div x-data="{ selectedPath: @js(old($selectedField, '')), previewUrl: @js($currentUrl ?: '') }" class="space-y-2.5">
        <input type="hidden" name="{{ $selectedField }}" :value="selectedPath">

        <template x-if="previewUrl">
            <div class="relative">
                <img :src="previewUrl" alt="Preview" class="{{ $previewClass }}">
                <span x-show="selectedPath" class="mt-1 inline-block text-[11px] text-emerald-700 font-medium">
                    Selected from gallery: <span x-text="selectedPath"></span>
                </span>
            </div>
        </template>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button"
                @click="window.cmsPickImage(item => { selectedPath = item.path; previewUrl = item.url; })"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 text-indigo-700 border border-indigo-200 rounded-lg text-xs font-semibold hover:bg-indigo-100 transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                Select from Gallery
            </button>
            <button type="button" x-show="selectedPath"
                @click="selectedPath = ''; previewUrl = @js($currentUrl ?: '');"
                class="px-2.5 py-1.5 border border-gray-200 text-gray-600 rounded-lg text-xs hover:bg-gray-50">
                Clear Selection
            </button>
        </div>

        <div>
            <label class="block text-[11px] text-gray-500">Or upload directly:</label>
            <input type="file" name="{{ $fieldName }}" accept="image/*"
                @change="if ($event.target.files && $event.target.files[0]) { selectedPath = ''; previewUrl = URL.createObjectURL($event.target.files[0]); }"
                class="{{ $fileClass }}">
        </div>

        @if ($hint)
            <p class="text-xs text-gray-500">{{ $hint }}</p>
        @endif
    </div>
@endif

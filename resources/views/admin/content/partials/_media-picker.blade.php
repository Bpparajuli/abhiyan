{{-- Reusable Visual Media Picker Modal (zero raw path dropdowns!) --}}
<div x-data="cmsMediaPicker()" x-show="open" x-cloak
    @open-media-picker.window="openPicker($event.detail)"
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 p-4">
    <div @click.outside="open = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl max-h-[85vh] flex flex-col overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b flex items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Choose an Image</h3>
                <p class="text-xs text-gray-500">Click any thumbnail to select it, or drag &amp; drop a new image below.</p>
            </div>
            <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-700 text-2xl leading-none">&times;</button>
        </div>

        <!-- Upload dropzone + Search -->
        <div class="px-6 py-3 bg-gray-50 border-b flex flex-wrap gap-3 items-center justify-between">
            <div class="flex flex-wrap gap-2 items-center flex-1">
                <input type="text" x-model="search" @input.debounce.300ms="fetchItems(1)"
                    placeholder="Search images..." class="rounded-lg border-gray-300 text-sm px-3 py-1.5 w-52">
                <select x-model="folder" @change="fetchItems(1)" class="rounded-lg border-gray-300 text-sm py-1.5">
                    <option value="">All folders</option>
                    <template x-for="f in folders" :key="f">
                        <option :value="f" x-text="f"></option>
                    </template>
                </select>
            </div>

            <label class="cursor-pointer bg-indigo-600 text-white px-4 py-1.5 rounded-lg text-sm font-medium hover:bg-indigo-700">
                <span x-show="!uploading">+ Upload New</span>
                <span x-show="uploading">Uploading...</span>
                <input type="file" accept="image/*" multiple class="hidden" @change="uploadFiles($event.target.files)">
            </label>
        </div>

        <!-- Drag & Drop Zone + Grid -->
        <div class="p-6 overflow-y-auto flex-1"
            @dragover.prevent="dragging = true"
            @dragleave.prevent="dragging = false"
            @drop.prevent="dragging = false; uploadFiles($event.dataTransfer.files)"
            :class="dragging ? 'bg-indigo-50 ring-2 ring-inset ring-indigo-400' : ''">
            <div x-show="loading" class="text-center py-12 text-gray-500 text-sm">Loading images...</div>
            <div x-show="!loading && items.length === 0" class="text-center py-12 text-gray-500 text-sm border-2 border-dashed rounded-xl">
                No images found. Drag &amp; drop an image here or click "+ Upload New".
            </div>
            <div x-show="!loading && items.length > 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                <template x-for="item in items" :key="item.id">
                    <button type="button" @click="select(item)"
                        class="group text-left border rounded-xl overflow-hidden hover:ring-2 hover:ring-indigo-600 transition bg-white">
                        <div class="h-28 bg-gray-100 overflow-hidden">
                            <img :src="item.url" :alt="item.alt || item.filename" class="w-full h-full object-cover group-hover:scale-105 transition">
                        </div>
                        <div class="p-2">
                            <p class="text-xs font-medium text-gray-800 truncate" x-text="item.alt || item.filename"></p>
                            <p class="text-[10px] text-gray-400" x-text="(item.width || '?') + '×' + (item.height || '?') + ' • ' + item.size"></p>
                        </div>
                    </button>
                </template>
            </div>
        </div>

        <!-- Footer pagination -->
        <div class="px-6 py-3 border-t bg-gray-50 flex justify-between items-center text-xs text-gray-600">
            <span x-text="error" class="text-red-600"></span>
            <div class="flex items-center gap-2">
                <button type="button" :disabled="page <= 1" @click="fetchItems(page - 1)" class="px-3 py-1 border rounded disabled:opacity-40">Prev</button>
                <span x-text="`Page ${page} / ${lastPage}`"></span>
                <button type="button" :disabled="page >= lastPage" @click="fetchItems(page + 1)" class="px-3 py-1 border rounded disabled:opacity-40">Next</button>
            </div>
        </div>
    </div>
</div>

<script>
    function cmsMediaPicker() {
        return {
            open: false,
            loading: false,
            uploading: false,
            dragging: false,
            search: '',
            folder: '',
            folders: [],
            items: [],
            page: 1,
            lastPage: 1,
            error: '',
            callback: null,

            openPicker(detail) {
                this.callback = detail?.callback || null;
                this.error = '';
                this.open = true;
                this.fetchItems(1);
            },

            async fetchItems(page = 1) {
                this.loading = true;
                this.page = page;
                try {
                    const params = new URLSearchParams({ page, q: this.search, folder: this.folder });
                    const res = await fetch(`{{ route('admin.content.media.picker') }}?${params}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    this.items = data.items || [];
                    this.folders = data.folders || [];
                    this.lastPage = data.last_page || 1;
                } catch (e) {
                    this.error = 'Could not load media library.';
                } finally {
                    this.loading = false;
                }
            },

            async uploadFiles(fileList) {
                if (!fileList || fileList.length === 0) return;
                this.uploading = true;
                this.error = '';
                const formData = new FormData();
                Array.from(fileList).forEach(f => formData.append('files[]', f));
                formData.append('folder', this.folder || 'content');
                try {
                    const res = await fetch(`{{ route('admin.content.media.store') }}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                            'Accept': 'application/json'
                        },
                        body: formData
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        this.error = data.message || 'Upload failed.';
                        return;
                    }
                    if (data.items && data.items.length === 1) {
                        this.select(data.items[0]);
                    } else {
                        this.fetchItems(1);
                    }
                } catch (e) {
                    this.error = 'Upload failed. Please try a smaller image.';
                } finally {
                    this.uploading = false;
                }
            },

            select(item) {
                if (typeof this.callback === 'function') {
                    this.callback(item);
                }
                this.open = false;
            }
        };
    }

    window.cmsPickImage = function (callback) {
        window.dispatchEvent(new CustomEvent('open-media-picker', { detail: { callback } }));
    };
</script>

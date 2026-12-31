{{-- Reusable Visual Media Picker Modal (supports single & multi-select across ALL disk folders) --}}
<div x-data="cmsMediaPicker()"
    x-init="$watch('open', value => { document.body.classList.toggle('overflow-hidden', value); })"
    x-show="open"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @open-media-picker.window="openPicker($event.detail)"
    @keydown.escape.window="closePicker()"
    @click.self="closePicker()"
    role="dialog"
    aria-modal="true"
    aria-label="Gallery Image Picker"
    class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/65 backdrop-blur-sm p-4 sm:p-8">
    <div x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-2"
        class="bg-white rounded-2xl shadow-2xl ring-1 ring-black/10 w-full max-w-4xl max-h-[82vh] flex flex-col overflow-hidden">
        <!-- Header -->
        <div class="shrink-0 px-5 py-3.5 border-b border-gray-200 flex items-center justify-between gap-4 bg-white">
            <div class="min-w-0">
                <h3 class="text-base sm:text-lg font-bold text-gray-900 truncate" x-text="multiple ? 'Select Images from Gallery' : 'Select an Image from Gallery'"></h3>
                <p class="text-xs text-gray-500 mt-0.5">
                    <span x-text="total + ' image(s)'"></span> across storage, uploads &amp; site folders.
                    <span x-show="multiple">Click thumbnails to toggle selection, then click &ldquo;Add Selected&rdquo;.</span>
                    <span x-show="!multiple">Click any thumbnail to select it, or press Esc / click outside to close.</span>
                </p>
            </div>
            <button type="button" @click="closePicker()" aria-label="Close gallery picker"
                class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-300 bg-white text-xs font-semibold text-gray-700 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Close
            </button>
        </div>

        <!-- Upload dropzone + Search -->
        <div class="shrink-0 px-5 py-3 bg-gray-50 border-b border-gray-200 flex flex-wrap gap-2.5 items-center justify-between">
            <div class="flex flex-wrap gap-2 items-center flex-1 min-w-0">
                <input type="text" x-model="search" @input.debounce.300ms="fetchItems(1)"
                    placeholder="Search filename or folder..." class="rounded-lg border-gray-300 text-sm px-3 py-1.5 w-full sm:w-56">
                <select x-model="folder" @change="fetchItems(1)" class="rounded-lg border-gray-300 text-sm py-1.5 max-w-[240px]">
                    <option value="">All folders</option>
                    <template x-for="f in folders" :key="f">
                        <option :value="f" x-text="f + (folderCounts[f] ? ' (' + folderCounts[f] + ')' : '')"></option>
                    </template>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <label class="cursor-pointer bg-indigo-600 text-white px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-medium hover:bg-indigo-700 transition">
                    <span x-show="!uploading">+ Upload New</span>
                    <span x-show="uploading">Uploading...</span>
                    <input type="file" accept="image/*" multiple class="hidden" @change="uploadFiles($event.target.files)">
                </label>
            </div>
        </div>

        <!-- Drag & Drop Zone + Grid -->
        <div class="p-5 overflow-y-auto min-h-0 flex-1 relative"
            @dragover.prevent="dragging = true"
            @dragleave.prevent="dragging = false"
            @drop.prevent="dragging = false; uploadFiles($event.dataTransfer.files)"
            :class="dragging ? 'bg-indigo-50 ring-2 ring-inset ring-indigo-400' : ''">
            <div x-show="resolving" class="absolute inset-0 bg-white/75 z-10 flex items-center justify-center text-sm font-semibold text-indigo-700">
                Preparing selected image(s)...
            </div>
            <div x-show="loading" class="text-center py-12 text-gray-500 text-sm">Loading images from all folders...</div>
            <div x-show="!loading && items.length === 0" class="text-center py-12 text-gray-500 text-sm border-2 border-dashed rounded-xl">
                No images found. Drag &amp; drop an image here or click &ldquo;+ Upload New&rdquo;.
            </div>
            <div x-show="!loading && items.length > 0" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                <template x-for="item in items" :key="item.id">
                    <button type="button" @click="handleClick(item)"
                        :class="isSelected(item.id) ? 'ring-2 ring-emerald-600 border-emerald-600' : 'border-gray-200 hover:ring-2 hover:ring-indigo-600'"
                        class="group text-left border rounded-xl overflow-hidden transition bg-white relative">
                        <div class="h-24 sm:h-28 bg-gray-100 overflow-hidden relative">
                            <img :src="item.url" :alt="item.alt || item.filename" class="w-full h-full object-cover group-hover:scale-105 transition" loading="lazy">
                            <span class="absolute top-1.5 right-1.5 px-1.5 py-0.5 rounded text-[9px] font-semibold text-white"
                                :class="item.disk === 'uploads' ? 'bg-amber-600/90' : (item.disk === 'public_images' ? 'bg-sky-600/90' : 'bg-indigo-600/90')"
                                x-text="item.source || 'Storage'"></span>
                            <span x-show="isSelected(item.id)"
                                class="absolute top-1.5 left-1.5 w-5 h-5 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">&check;</span>
                        </div>
                        <div class="p-2">
                            <p class="text-xs font-medium text-gray-800 truncate" :title="item.filename" x-text="item.alt || item.filename"></p>
                            <p class="text-[10px] text-gray-400 truncate" x-text="(item.width || '?') + '×' + (item.height || '?') + ' • ' + item.size + ' • ' + item.folder"></p>
                        </div>
                    </button>
                </template>
            </div>
        </div>

        <!-- Footer pagination + actions -->
        <div class="shrink-0 px-5 py-3 border-t border-gray-200 bg-gray-50 flex flex-wrap justify-between items-center gap-3 text-xs text-gray-600">
            <div class="flex items-center gap-2 min-w-0">
                <button type="button" @click="closePicker()"
                    class="px-3 py-1.5 rounded-lg border border-gray-300 bg-white font-semibold text-gray-700 hover:bg-gray-100 transition">
                    Cancel
                </button>
                <span x-show="error" x-text="error" class="text-red-600 font-medium truncate"></span>
            </div>
            <div class="flex items-center gap-2">
                <template x-if="multiple && selectedIds.length > 0">
                    <button type="button" @click="confirmMultiple()" :disabled="resolving"
                        class="bg-emerald-600 text-white px-3.5 py-1.5 rounded-lg text-xs font-semibold hover:bg-emerald-700 disabled:opacity-50 transition mr-2">
                        <span x-show="!resolving" x-text="'Add ' + selectedIds.length + ' Selected'"></span>
                        <span x-show="resolving">Preparing...</span>
                    </button>
                </template>
                <button type="button" :disabled="page <= 1" @click="fetchItems(page - 1)" class="px-3 py-1.5 border border-gray-300 bg-white rounded-lg disabled:opacity-40 hover:bg-gray-100">Prev</button>
                <span class="tabular-nums" x-text="`Page ${page} / ${lastPage}`"></span>
                <button type="button" :disabled="page >= lastPage" @click="fetchItems(page + 1)" class="px-3 py-1.5 border border-gray-300 bg-white rounded-lg disabled:opacity-40 hover:bg-gray-100">Next</button>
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
            resolving: false,
            dragging: false,
            multiple: false,
            search: '',
            folder: '',
            folders: [],
            folderCounts: {},
            total: 0,
            items: [],
            selectedMap: {},
            selectedIds: [],
            page: 1,
            lastPage: 1,
            error: '',
            callback: null,

            openPicker(detail) {
                this.callback = detail?.callback || null;
                this.multiple = Boolean(detail?.multiple);
                this.selectedMap = {};
                this.selectedIds = [];
                this.error = '';
                this.open = true;
                this.fetchItems(1);
            },

            closePicker() {
                this.open = false;
                document.body.classList.remove('overflow-hidden');
            },

            isSelected(id) {
                return this.selectedIds.includes(id);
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
                    this.folderCounts = data.folder_counts || {};
                    this.total = data.total || 0;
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
                formData.append('folder', this.folder && !this.folder.startsWith('uploads') && !this.folder.startsWith('site-images') ? this.folder : 'media');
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
                    if (!this.multiple && data.items && data.items.length === 1) {
                        this.finishSelection(data.items[0]);
                    } else if (this.multiple && data.items && data.items.length > 0) {
                        data.items.forEach(item => {
                            if (!this.selectedIds.includes(item.id)) {
                                this.selectedIds.push(item.id);
                                this.selectedMap[item.id] = item;
                            }
                        });
                        await this.fetchItems(1);
                    } else {
                        await this.fetchItems(1);
                    }
                } catch (e) {
                    this.error = 'Upload failed. Please try a smaller image.';
                } finally {
                    this.uploading = false;
                }
            },

            async resolveItem(item) {
                if (!item || !item.disk || item.disk === 'public') {
                    return item;
                }
                const res = await fetch(`{{ route('admin.content.media.select') }}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ media_id: item.id })
                });
                const data = await res.json();
                if (!res.ok || !data.item) {
                    throw new Error(data.message || 'Could not prepare selected image.');
                }
                return data.item;
            },

            async handleClick(item) {
                if (this.multiple) {
                    if (this.selectedIds.includes(item.id)) {
                        this.selectedIds = this.selectedIds.filter(id => id !== item.id);
                        delete this.selectedMap[item.id];
                    } else {
                        this.selectedIds.push(item.id);
                        this.selectedMap[item.id] = item;
                    }
                    return;
                }

                this.resolving = true;
                this.error = '';
                try {
                    const ready = await this.resolveItem(item);
                    this.finishSelection(ready);
                } catch (e) {
                    this.error = e.message || 'Could not select image.';
                } finally {
                    this.resolving = false;
                }
            },

            async confirmMultiple() {
                if (this.selectedIds.length === 0) return;
                this.resolving = true;
                this.error = '';
                try {
                    const resolved = [];
                    for (const id of this.selectedIds) {
                        const raw = this.selectedMap[id];
                        resolved.push(await this.resolveItem(raw));
                    }
                    if (typeof this.callback === 'function') {
                        this.callback(resolved);
                    }
                    this.closePicker();
                } catch (e) {
                    this.error = e.message || 'Could not prepare selected images.';
                } finally {
                    this.resolving = false;
                }
            },

            finishSelection(item) {
                if (typeof this.callback === 'function') {
                    this.callback(item);
                }
                this.closePicker();
            }
        };
    }

    window.cmsPickImage = function (callback) {
        window.dispatchEvent(new CustomEvent('open-media-picker', { detail: { callback, multiple: false } }));
    };

    window.cmsPickImages = function (callback) {
        window.dispatchEvent(new CustomEvent('open-media-picker', { detail: { callback, multiple: true } }));
    };
</script>

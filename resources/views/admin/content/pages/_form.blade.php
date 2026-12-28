@php
    $isEdit = isset($page) && $page && $page->exists;
    $rawSections = $isEdit ? ($page->sections ?? []) : [];

    // Normalize legacy/string sections so Alpine builder handles every block reliably.
    $initialSections = [];
    foreach ($rawSections as $idx => $sec) {
        if (is_string($sec)) {
            $sec = ['type' => $sec];
        }
        $type = $sec['type'] ?? 'text';
        $sec['type'] = $type;
        $sec['_uid'] = 'sec_' . $idx . '_' . uniqid();
        $sec['_collapsed'] = $idx > 0;
        if ($type === 'hero' && !preg_match('/^#[0-9a-fA-F]{6}$/', (string) ($sec['bg_color'] ?? ''))) {
            $sec['bg_color'] = '#1e293b';
        }
        if ($type === 'features' && !is_array($sec['features'] ?? null)) {
            $sec['features'] = [];
        }
        if ($type === 'gallery') {
            $imgs = $sec['images'] ?? [];
            $sec['images'] = is_array($imgs)
                ? array_values(array_filter($imgs))
                : array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $imgs) ?: [])));
        }
        $initialSections[] = $sec;
    }

    $templates = $templates ?? ['default', 'full_width', 'landing'];
    $storageBaseUrl = asset('storage') . '/';
@endphp

<div x-data="visualPageBuilder(@js($initialSections), @js($storageBaseUrl))" class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b">
        <div>
            <h2 class="text-xl font-bold text-gray-900">{{ $isEdit ? 'Edit Page: ' . $page->title : 'Create New Page' }}</h2>
            @if ($isEdit)
                <p class="text-xs text-gray-500">URL: <code>/page/{{ $page->slug }}</code></p>
            @endif
        </div>
        <div class="flex gap-2">
            @if ($isEdit)
                <a href="{{ route('admin.pages.preview', $page->id) }}" target="_blank"
                    class="px-3 py-1.5 border border-blue-300 text-blue-700 rounded-lg text-xs font-medium hover:bg-blue-50">Preview Page ↗</a>
                @if ($page->is_active)
                    <a href="{{ route('page.show', $page->slug) }}" target="_blank"
                        class="px-3 py-1.5 border border-gray-300 text-gray-700 rounded-lg text-xs font-medium hover:bg-gray-50">View Live ↗</a>
                @endif
            @endif
        </div>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admin.pages.update', $page) : route('admin.pages.store') }}"
        id="pageForm" @submit="prepareSubmit($event)" @input="dirty = true" @change="dirty = true" class="space-y-6">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <!-- Basic Info -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-gray-50 rounded-xl p-4 border">
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-800 mb-1">Page Title *</label>
                <input type="text" name="title" required value="{{ old('title', $isEdit ? $page->title : '') }}"
                    @input="if (!isEditMode && !nameTouched) pageName = slugify($event.target.value)"
                    placeholder="e.g., About Us" class="w-full rounded-lg border-gray-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-800 mb-1">Visibility</label>
                <label class="inline-flex items-center gap-2 mt-2 text-sm text-gray-700 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $isEdit ? $page->is_active : true)) class="rounded border-gray-300 text-indigo-600">
                    <span>Published (live)</span>
                </label>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-600 mb-1">Short URL Name *</label>
                <input type="text" name="name" x-model="pageName" @input="nameTouched = true" required
                    placeholder="about-us" class="w-full rounded-lg border-gray-300 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Layout Template</label>
                <select name="template" class="w-full rounded-lg border-gray-300 text-sm">
                    @foreach ($templates as $temp)
                        <option value="{{ $temp }}" @selected(old('template', $isEdit ? $page->template : 'default') === $temp)>
                            {{ ucfirst(str_replace('_', ' ', $temp)) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Visual Sections Stack -->
        <div class="space-y-3">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-gray-900">Page Sections</h3>
                    <p class="text-xs text-gray-500">Drag sections (or use ↑ / ↓) to reorder. Click a block header to collapse or expand.</p>
                </div>
                <button type="button" @click="pickerOpen = true"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700">+ Add Section</button>
            </div>

            <template x-if="sections.length === 0">
                <div class="text-center py-10 border-2 border-dashed rounded-xl text-gray-500 text-sm">
                    No sections yet. Click <strong>+ Add Section</strong> to build your page visually.
                </div>
            </template>

            <div class="space-y-3">
                <template x-for="(sec, idx) in sections" :key="sec._uid">
                    <div class="border rounded-xl bg-white shadow-sm overflow-hidden transition"
                        draggable="true"
                        @dragstart="dragIdx = idx"
                        @dragover.prevent
                        @drop.prevent="dropAt(idx)">
                        <!-- Section Header -->
                        <div class="px-4 py-3 bg-gray-50 border-b flex items-center justify-between gap-2 cursor-move">
                            <div class="flex items-center gap-2 min-w-0" @click="sec._collapsed = !sec._collapsed">
                                <span class="text-gray-400 select-none" title="Drag to reorder">⋮⋮</span>
                                <span class="text-base" x-text="metaFor(sec.type).icon"></span>
                                <span class="font-semibold text-sm text-gray-900" x-text="metaFor(sec.type).label"></span>
                                <span class="text-xs text-gray-400 truncate" x-text="sec.title ? '— ' + sec.title : ''"></span>
                            </div>
                            <div class="flex items-center gap-1 flex-shrink-0">
                                <button type="button" @click="moveUp(idx)" :disabled="idx === 0" class="px-2 py-1 text-xs border rounded bg-white disabled:opacity-30" title="Move up">↑</button>
                                <button type="button" @click="moveDown(idx)" :disabled="idx === sections.length - 1" class="px-2 py-1 text-xs border rounded bg-white disabled:opacity-30" title="Move down">↓</button>
                                <button type="button" @click="duplicate(idx)" class="px-2 py-1 text-xs border rounded bg-white hover:bg-gray-100" title="Duplicate">Copy</button>
                                <button type="button" @click="sec._collapsed = !sec._collapsed" class="px-2 py-1 text-xs border rounded bg-white hover:bg-gray-100" x-text="sec._collapsed ? 'Edit' : 'Hide'"></button>
                                <button type="button" @click="remove(idx)" class="px-2 py-1 text-xs border border-red-200 text-red-600 rounded bg-white hover:bg-red-50" title="Delete">✕</button>
                            </div>
                        </div>

                        <!-- Section Fields -->
                        <div x-show="!sec._collapsed" x-cloak class="p-4 space-y-3 text-sm">
                            <!-- HERO -->
                            <template x-if="sec.type === 'hero'">
                                <div class="space-y-3">
                                    <input type="text" x-model="sec.title" placeholder="Main Headline" class="w-full rounded-lg border-gray-300 text-sm">
                                    <textarea x-model="sec.subtitle" rows="2" placeholder="Short subtitle" class="w-full rounded-lg border-gray-300 text-sm"></textarea>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        <input type="text" x-model="sec.button_text" placeholder="Button Label (optional)" class="rounded-lg border-gray-300 text-sm">
                                        <input type="text" x-model="sec.button_link" list="cms-link-options" placeholder="Button Link (pick or paste)" class="rounded-lg border-gray-300 text-sm">
                                    </div>
                                    <div class="flex flex-wrap items-center gap-4">
                                        <label class="flex items-center gap-2 text-xs text-gray-600">
                                            <span>Background Color:</span>
                                            <input type="color" x-model="sec.bg_color" class="w-9 h-9 rounded border cursor-pointer">
                                        </label>
                                        <div class="flex items-center gap-3">
                                            <template x-if="sec.image">
                                                <img :src="resolveUrl(sec.image)" class="w-20 h-14 object-cover rounded border">
                                            </template>
                                            <button type="button" @click="pickSingleImage(sec, 'image')" class="px-3 py-1.5 bg-indigo-50 text-indigo-700 border border-indigo-200 rounded-lg text-xs font-semibold">Choose Banner Image</button>
                                            <button type="button" x-show="sec.image" @click="sec.image = ''" class="text-xs text-gray-500">Clear</button>
                                        </div>
                                    </div>
                                </div>
                            </template>

                            <!-- TEXT (Built-in Visual Rich Text Editor!) -->
                            <template x-if="sec.type === 'text'">
                                <div class="space-y-3">
                                    <input type="text" x-model="sec.title" placeholder="Section Heading (optional)" class="w-full rounded-lg border-gray-300 text-sm">
                                    <div class="border rounded-lg overflow-hidden">
                                        <div class="bg-gray-50 border-b px-2 py-1.5 flex flex-wrap gap-1 text-xs">
                                            <button type="button" @click="exec(sec._uid, 'bold')" class="px-2 py-1 rounded hover:bg-gray-200 font-bold">B</button>
                                            <button type="button" @click="exec(sec._uid, 'italic')" class="px-2 py-1 rounded hover:bg-gray-200 italic">I</button>
                                            <button type="button" @click="exec(sec._uid, 'underline')" class="px-2 py-1 rounded hover:bg-gray-200 underline">U</button>
                                            <button type="button" @click="exec(sec._uid, 'formatBlock', 'h2')" class="px-2 py-1 rounded hover:bg-gray-200 font-semibold">H2</button>
                                            <button type="button" @click="exec(sec._uid, 'formatBlock', 'h3')" class="px-2 py-1 rounded hover:bg-gray-200 font-semibold">H3</button>
                                            <button type="button" @click="exec(sec._uid, 'insertUnorderedList')" class="px-2 py-1 rounded hover:bg-gray-200">• List</button>
                                            <button type="button" @click="exec(sec._uid, 'insertOrderedList')" class="px-2 py-1 rounded hover:bg-gray-200">1. List</button>
                                            <button type="button" @click="insertLink(sec._uid)" class="px-2 py-1 rounded hover:bg-gray-200 text-indigo-600">Link</button>
                                            <button type="button" @click="insertEditorImage(sec)" class="px-2 py-1 rounded hover:bg-gray-200 text-indigo-600">🖼️ Image</button>
                                            <button type="button" @click="exec(sec._uid, 'removeFormat')" class="px-2 py-1 rounded hover:bg-gray-200 text-gray-500">Clear</button>
                                        </div>
                                        <div contenteditable="true"
                                            :id="'rte-' + sec._uid"
                                            x-init="$el.innerHTML = sec.content || ''"
                                            @input="sec.content = $el.innerHTML; dirty = true"
                                            class="p-3 min-h-[160px] prose max-w-none text-sm focus:outline-none"></div>
                                    </div>
                                </div>
                            </template>

                            <!-- IMAGE -->
                            <template x-if="sec.type === 'image'">
                                <div class="space-y-3">
                                    <div class="flex flex-wrap items-center gap-4">
                                        <img :src="sec.image ? resolveUrl(sec.image) : '{{ asset('images/placeholder.jpg') }}'" class="w-40 h-28 object-cover rounded-lg border bg-gray-100">
                                        <div class="space-y-2">
                                            <button type="button" @click="pickSingleImage(sec, 'image')" class="px-3 py-1.5 bg-indigo-50 text-indigo-700 border border-indigo-200 rounded-lg text-xs font-semibold">Choose / Upload Image</button>
                                            <select x-model="sec.alignment" class="block rounded-lg border-gray-300 text-xs">
                                                <option value="center">Center</option>
                                                <option value="left">Align Left</option>
                                                <option value="right">Align Right</option>
                                            </select>
                                        </div>
                                    </div>
                                    <input type="text" x-model="sec.caption" placeholder="Caption below image (optional)" class="w-full rounded-lg border-gray-300 text-sm">
                                </div>
                            </template>

                            <!-- GALLERY (Real Array + Visual Thumbnails!) -->
                            <template x-if="sec.type === 'gallery'">
                                <div class="space-y-3">
                                    <input type="text" x-model="sec.title" placeholder="Gallery Title (optional)" class="w-full rounded-lg border-gray-300 text-sm">
                                    <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                                        <template x-for="(imgPath, imgIdx) in (sec.images || [])" :key="imgIdx">
                                            <div class="relative group rounded-lg overflow-hidden border h-20 bg-gray-100">
                                                <img :src="resolveUrl(imgPath)" class="w-full h-full object-cover">
                                                <button type="button" @click="sec.images.splice(imgIdx, 1); dirty = true"
                                                    class="absolute top-1 right-1 bg-red-600 text-white rounded-full w-5 h-5 text-xs leading-none">×</button>
                                            </div>
                                        </template>
                                        <button type="button" @click="addGalleryImage(sec)"
                                            class="h-20 border-2 border-dashed border-indigo-300 rounded-lg flex flex-col items-center justify-center text-indigo-600 text-xs font-semibold hover:bg-indigo-50">
                                            <span>+ Add</span><span>Image</span>
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <!-- FEATURES (Fixed Nested Array Persistence!) -->
                            <template x-if="sec.type === 'features'">
                                <div class="space-y-3">
                                    <input type="text" x-model="sec.title" placeholder="Section Title (e.g., Why Travel With Us)" class="w-full rounded-lg border-gray-300 text-sm">
                                    <div class="space-y-2">
                                        <template x-for="(feat, fIdx) in (sec.features || [])" :key="fIdx">
                                            <div class="grid grid-cols-12 gap-2 items-start bg-gray-50 p-2 rounded-lg border">
                                                <input type="text" x-model="feat.icon" placeholder="Icon" class="col-span-2 rounded border-gray-300 text-center text-sm">
                                                <input type="text" x-model="feat.title" placeholder="Feature title" class="col-span-4 rounded border-gray-300 text-sm">
                                                <input type="text" x-model="feat.description" placeholder="Short description" class="col-span-5 rounded border-gray-300 text-sm">
                                                <button type="button" @click="sec.features.splice(fIdx, 1); dirty = true" class="col-span-1 text-red-600 text-center py-2">✕</button>
                                            </div>
                                        </template>
                                    </div>
                                    <button type="button" @click="if (!sec.features) sec.features = []; sec.features.push({ icon: '✨', title: '', description: '' }); dirty = true"
                                        class="text-xs font-semibold text-indigo-600 hover:underline">+ Add Feature Item</button>
                                </div>
                            </template>

                            <!-- CTA -->
                            <template x-if="sec.type === 'cta'">
                                <div class="space-y-3">
                                    <input type="text" x-model="sec.title" placeholder="Call-to-Action Headline" class="w-full rounded-lg border-gray-300 text-sm">
                                    <textarea x-model="sec.description" rows="2" placeholder="Short supporting sentence" class="w-full rounded-lg border-gray-300 text-sm"></textarea>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        <input type="text" x-model="sec.button_text" placeholder="Button Label" class="rounded-lg border-gray-300 text-sm">
                                        <input type="text" x-model="sec.button_link" list="cms-link-options" placeholder="Button Link (pick or paste)" class="rounded-lg border-gray-300 text-sm">
                                    </div>
                                </div>
                            </template>

                            <!-- CONTACT -->
                            <template x-if="sec.type === 'contact'">
                                <div class="space-y-3">
                                    <input type="text" x-model="sec.title" placeholder="Contact Section Title" class="w-full rounded-lg border-gray-300 text-sm">
                                    <p class="text-xs text-gray-500">Leave address/email/phone blank to automatically use your global Contact Info.</p>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                        <input type="text" x-model="sec.email" placeholder="Custom Email (optional)" class="rounded-lg border-gray-300 text-sm">
                                        <input type="text" x-model="sec.phone" placeholder="Custom Phone (optional)" class="rounded-lg border-gray-300 text-sm">
                                    </div>
                                    <textarea x-model="sec.address" rows="2" placeholder="Custom Address (optional)" class="w-full rounded-lg border-gray-300 text-sm"></textarea>
                                </div>
                            </template>

                            <!-- TESTIMONIALS / PACKAGES -->
                            <template x-if="sec.type === 'testimonials' || sec.type === 'packages'">
                                <div class="space-y-2">
                                    <input type="text" x-model="sec.title" :placeholder="sec.type === 'testimonials' ? 'Testimonials Heading' : 'Featured Packages Heading'" class="w-full rounded-lg border-gray-300 text-sm">
                                    <p class="text-xs text-indigo-700 bg-indigo-50 rounded p-2"
                                        x-text="sec.type === 'testimonials' ? 'Approved testimonials are loaded automatically from your Testimonials manager.' : 'Featured packages are loaded automatically from your Packages catalog.'"></p>
                                </div>
                            </template>

                            <!-- Per-section Advanced CSS (hidden by default!) -->
                            <details class="pt-2 border-t text-xs text-gray-500">
                                <summary class="cursor-pointer hover:text-gray-800">Advanced (for developers)</summary>
                                <textarea x-model="sec.custom_css" rows="2" placeholder="Optional custom CSS for this section" class="mt-2 w-full rounded border-gray-300 font-mono text-xs"></textarea>
                            </details>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- SEO Settings -->
        <div class="bg-gray-50 rounded-xl p-4 border space-y-3">
            <h3 class="text-sm font-bold text-gray-900">Search Engine (SEO) Preview</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Google Search Title</label>
                    <input type="text" name="seo[meta_title]" value="{{ old('seo.meta_title', $isEdit ? $page->meta_title : '') }}" maxlength="70" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Short Description (for Google)</label>
                    <textarea name="seo[meta_description]" rows="2" maxlength="160" class="w-full rounded-lg border-gray-300 text-sm">{{ old('seo.meta_description', $isEdit ? $page->meta_description : '') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Collapsed Developer-Only Settings -->
        <details class="bg-gray-50 rounded-xl p-4 border text-sm">
            <summary class="cursor-pointer font-semibold text-gray-600">Advanced Settings (for developers)</summary>
            <div class="mt-3 space-y-3">
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Meta Keywords</label>
                    <input type="text" name="seo[meta_keywords]" value="{{ old('seo.meta_keywords', $isEdit ? $page->meta_keywords : '') }}" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-gray-600 mb-1">Page Custom CSS</label>
                    <textarea name="custom_css" rows="4" class="w-full rounded-lg border-gray-300 font-mono text-xs">{{ old('custom_css', $isEdit ? $page->custom_css : '') }}</textarea>
                </div>
            </div>
        </details>

        <input type="hidden" name="sections" id="sections-json">

        <div class="flex flex-wrap justify-between items-center gap-3 pt-2 border-t">
            <span x-show="dirty" class="text-xs text-amber-700 font-semibold">● Unsaved changes</span>
            <span x-show="!dirty" class="text-xs text-gray-400">Ready</span>
            <div class="flex gap-2">
                <a href="{{ route('admin.content.site.index', ['group' => 'dynamic-pages']) }}" class="px-4 py-2 border border-gray-300 rounded-lg text-sm text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="px-5 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700">
                    {{ $isEdit ? 'Update Page' : 'Create Page' }}
                </button>
            </div>
        </div>
    </form>

    @if ($isEdit && isset($editingPageRevisions) && $editingPageRevisions->isNotEmpty())
        <div class="pt-4 border-t">
            <h3 class="text-sm font-bold text-gray-800 mb-2">Previous Page Versions</h3>
            <div class="space-y-1 text-xs">
                @foreach ($editingPageRevisions as $rev)
                    <div class="flex justify-between items-center py-1.5 border-b last:border-0">
                        <span class="text-gray-600">{{ $rev->created_at->format('M d, Y H:i') }} — {{ $rev->summary }}</span>
                        <form method="POST" action="{{ route('admin.cms.revisions.restore', $rev) }}" onsubmit="return confirm('Restore this page version?')">
                            @csrf
                            <button type="submit" class="text-indigo-600 font-semibold hover:underline">Restore</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Visual "Add Section" Card Picker Modal -->
    <div x-show="pickerOpen" x-cloak @keydown.escape.window="pickerOpen = false"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div @click.outside="pickerOpen = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-bold text-gray-900">Add a Section</h3>
                <button type="button" @click="pickerOpen = false" class="text-gray-400 text-2xl leading-none">&times;</button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                <template x-for="opt in sectionCatalog" :key="opt.type">
                    <button type="button" @click="addSection(opt.type); pickerOpen = false"
                        class="text-left border rounded-xl p-3.5 hover:border-indigo-500 hover:bg-indigo-50 transition">
                        <div class="text-2xl mb-1" x-text="opt.icon"></div>
                        <div class="font-semibold text-sm text-gray-900" x-text="opt.label"></div>
                        <div class="text-[11px] text-gray-500 mt-0.5" x-text="opt.desc"></div>
                    </button>
                </template>
            </div>
        </div>
    </div>
</div>

@once
    @include('admin.content.partials._media-picker')
    @include('admin.content.partials._link-datalist')
@endonce

<script>
    function visualPageBuilder(initial, storageBase) {
        return {
            sections: Array.isArray(initial) ? initial : [],
            storageBase: storageBase,
            pickerOpen: false,
            dragIdx: null,
            dirty: false,
            isEditMode: {{ $isEdit ? 'true' : 'false' }},
            pageName: @json(old('name', $isEdit ? $page->name : '')),
            nameTouched: {{ $isEdit ? 'true' : 'false' }},
            sectionCatalog: [
                { type: 'hero', icon: '🌄', label: 'Hero Banner', desc: 'Large headline, image & button' },
                { type: 'text', icon: '📝', label: 'Rich Text', desc: 'Formatted paragraphs, lists & images' },
                { type: 'image', icon: '🖼️', label: 'Single Image', desc: 'Photo with caption & alignment' },
                { type: 'gallery', icon: '🧱', label: 'Photo Gallery', desc: 'Grid of multiple images' },
                { type: 'features', icon: '✨', label: 'Key Features', desc: '3-column highlights with icons' },
                { type: 'cta', icon: '📣', label: 'Call to Action', desc: 'Bold strip with action button' },
                { type: 'contact', icon: '✉️', label: 'Contact Block', desc: 'Details + working inquiry form' },
                { type: 'testimonials', icon: '⭐', label: 'Testimonials', desc: 'Auto-loads approved reviews' },
                { type: 'packages', icon: '🏔️', label: 'Packages Grid', desc: 'Auto-loads featured packages' },
            ],

            init() {
                window.addEventListener('beforeunload', (e) => {
                    if (this.dirty) {
                        e.preventDefault();
                        e.returnValue = '';
                    }
                });
            },

            metaFor(type) {
                return this.sectionCatalog.find(s => s.type === type) || { icon: '📄', label: type };
            },

            slugify(val) {
                return (val || '').toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
            },

            resolveUrl(path) {
                if (!path) return '';
                if (/^https?:\/\//i.test(path)) return path;
                return this.storageBase + path.replace(/^\/+/, '');
            },

            addSection(type) {
                const base = { _uid: 'sec_' + Date.now() + '_' + Math.random().toString(36).slice(2, 6), _collapsed: false, type, title: '' };
                if (type === 'hero') Object.assign(base, { subtitle: '', button_text: '', button_link: '', bg_color: '#1e293b', image: '' });
                if (type === 'text') base.content = '<p>Start writing here...</p>';
                if (type === 'image') Object.assign(base, { image: '', caption: '', alignment: 'center' });
                if (type === 'gallery') base.images = [];
                if (type === 'features') base.features = [{ icon: '✨', title: 'Highlight', description: 'Explain the benefit briefly.' }];
                if (type === 'cta') Object.assign(base, { description: '', button_text: 'Learn More', button_link: '/contact' });
                if (type === 'contact') Object.assign(base, { address: '', email: '', phone: '' });
                this.sections.push(base);
                this.dirty = true;
            },

            moveUp(idx) {
                if (idx <= 0) return;
                const copy = [...this.sections];
                [copy[idx - 1], copy[idx]] = [copy[idx], copy[idx - 1]];
                this.sections = copy;
                this.dirty = true;
            },

            moveDown(idx) {
                if (idx >= this.sections.length - 1) return;
                const copy = [...this.sections];
                [copy[idx], copy[idx + 1]] = [copy[idx + 1], copy[idx]];
                this.sections = copy;
                this.dirty = true;
            },

            dropAt(targetIdx) {
                if (this.dragIdx === null || this.dragIdx === targetIdx) return;
                const copy = [...this.sections];
                const [moved] = copy.splice(this.dragIdx, 1);
                copy.splice(targetIdx, 0, moved);
                this.sections = copy;
                this.dragIdx = null;
                this.dirty = true;
            },

            duplicate(idx) {
                const clone = JSON.parse(JSON.stringify(this.sections[idx]));
                clone._uid = 'sec_' + Date.now() + '_' + Math.random().toString(36).slice(2, 6);
                clone._collapsed = false;
                this.sections.splice(idx + 1, 0, clone);
                this.dirty = true;
            },

            remove(idx) {
                if (!confirm('Remove this section?')) return;
                this.sections.splice(idx, 1);
                this.dirty = true;
            },

            pickSingleImage(sec, field) {
                window.cmsPickImage(item => {
                    sec[field] = item.path;
                    this.dirty = true;
                });
            },

            addGalleryImage(sec) {
                window.cmsPickImage(item => {
                    if (!Array.isArray(sec.images)) sec.images = [];
                    sec.images.push(item.path);
                    this.dirty = true;
                });
            },

            exec(uid, cmd, value = null) {
                const el = document.getElementById('rte-' + uid);
                if (!el) return;
                el.focus();
                document.execCommand(cmd, false, value);
                const sec = this.sections.find(s => s._uid === uid);
                if (sec) sec.content = el.innerHTML;
                this.dirty = true;
            },

            insertLink(uid) {
                const url = prompt('Enter URL (e.g. /packages or https://example.com):');
                if (!url) return;
                this.exec(uid, 'createLink', url);
            },

            insertEditorImage(sec) {
                window.cmsPickImage(item => {
                    const el = document.getElementById('rte-' + sec._uid);
                    if (!el) return;
                    el.focus();
                    document.execCommand('insertImage', false, item.url);
                    sec.content = el.innerHTML;
                    this.dirty = true;
                });
            },

            prepareSubmit() {
                // Flush latest HTML from contenteditable editors & strip UI-only keys.
                const clean = this.sections.map((sec, idx) => {
                    if (sec.type === 'text') {
                        const el = document.getElementById('rte-' + sec._uid);
                        if (el) sec.content = el.innerHTML;
                    }
                    const copy = JSON.parse(JSON.stringify(sec));
                    delete copy._uid;
                    delete copy._collapsed;
                    copy.order = idx;
                    return copy;
                });
                document.getElementById('sections-json').value = JSON.stringify(clean);
                this.dirty = false;
            }
        };
    }
</script>

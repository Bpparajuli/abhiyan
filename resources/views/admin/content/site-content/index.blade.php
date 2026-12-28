@extends('layouts.admin')

@section('content')
    @php
        $showPreviewToggle = $groupKey === 'home';
        $previewUrl = route('home', ['cms_preview' => 1]);
    @endphp

    <div x-data="{
        showPreview: {{ $showPreviewToggle ? 'true' : 'false' }},
        previewDevice: 'desktop',
        activeSection: '{{ $sections[0]['id'] ?? '' }}',
        dirty: false,
        focusSection(id) {
            this.activeSection = id;
            const frame = this.$refs.previewFrame;
            if (frame && frame.contentWindow) {
                frame.contentWindow.postMessage({ type: 'cms:highlight', section: id }, window.location.origin);
            }
        }
    }"
    @message.window="
        if ($event.origin === window.location.origin && $event.data?.type === 'cms:select' && $event.data.section) {
            activeSection = $event.data.section;
            const el = document.getElementById('cms-card-' + $event.data.section);
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    ">
        <!-- Top Header -->
        <div class="flex flex-wrap justify-between items-center gap-4 mb-5">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Website Content</h1>
                <p class="text-sm text-gray-500 mt-0.5">Edit your site visually by page and section. Save a private draft to review, then Publish Live when ready.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if ($showPreviewToggle)
                    <button type="button" @click="showPreview = !showPreview"
                        class="px-3.5 py-2 border rounded-lg text-sm font-medium bg-white hover:bg-gray-50"
                        :class="showPreview ? 'border-indigo-600 text-indigo-600' : 'border-gray-300 text-gray-700'">
                        <span x-text="showPreview ? 'Hide Live Preview' : 'Show Live Preview'"></span>
                    </button>
                    <a href="{{ $previewUrl }}" target="_blank"
                        class="px-3.5 py-2 border border-gray-300 bg-white text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium">Open Preview ↗</a>
                @endif
                <a href="{{ route('admin.menus.index') }}" class="px-3.5 py-2 border border-gray-300 bg-white text-gray-700 rounded-lg hover:bg-gray-50 text-sm font-medium">Menus</a>
                <a href="{{ route('admin.content.media.index') }}" class="px-3.5 py-2 border border-indigo-600 text-indigo-600 rounded-lg hover:bg-indigo-50 text-sm font-medium">🖼️ Media Library</a>
            </div>
        </div>

        <!-- Tabs -->
        <div class="flex flex-wrap gap-2 mb-5">
            @foreach ($groups as $key => $g)
                <a href="{{ route('admin.content.site.index', ['group' => $key]) }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition {{ $key === $groupKey ? 'bg-indigo-600 text-white shadow' : 'bg-white text-gray-700 hover:bg-gray-100 shadow-sm' }}">
                    <span>{{ $g['icon'] ?? '' }}</span>
                    <span>{{ $g['label'] }}</span>
                    @if (!empty($draftGroups[$key]))
                        <span class="text-[10px] px-1.5 py-0.5 rounded-full {{ $key === $groupKey ? 'bg-amber-300 text-amber-950' : 'bg-amber-100 text-amber-800' }}">Draft</span>
                    @endif
                </a>
            @endforeach
        </div>

        @if ($hasDraft)
            <div class="mb-5 bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 flex flex-wrap justify-between items-center gap-3">
                <div class="text-sm text-amber-900">
                    <strong>Unpublished draft changes saved.</strong> Visitors still see the live version until you click <em>Publish Live</em>.
                </div>
                <form method="POST" action="{{ route('admin.content.site.discard-draft') }}" onsubmit="return confirm('Discard all unpublished draft changes for this section?')">
                    @csrf
                    <input type="hidden" name="group" value="{{ $groupKey }}">
                    <button type="submit" class="text-xs px-3 py-1.5 border border-amber-400 text-amber-900 rounded-md hover:bg-amber-100 font-medium">Discard Draft</button>
                </form>
            </div>
        @endif

        @if ($groupKey === 'dynamic-pages')
            {{-- Dynamic Pages Manager --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-4 xl:col-span-3">
                    <div class="bg-white rounded-xl shadow p-4">
                        <div class="flex justify-between items-center mb-4">
                            <h2 class="font-semibold text-gray-900">All Pages ({{ $pages->count() }})</h2>
                            <a href="{{ route('admin.content.site.index', ['group' => 'dynamic-pages', 'new' => 1]) }}"
                                class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-xs font-semibold hover:bg-indigo-700">+ New Page</a>
                        </div>
                        <ul class="divide-y divide-gray-100">
                            @forelse ($pages as $p)
                                @php $isSelected = $editingPage && $editingPage->id === $p->id; @endphp
                                <li class="py-3 px-2 rounded-lg {{ $isSelected ? 'bg-indigo-50' : '' }}">
                                    <div class="flex justify-between items-start gap-2">
                                        <div class="min-w-0">
                                            <a href="{{ $p->trashed() ? '#' : route('admin.content.site.index', ['group' => 'dynamic-pages', 'page' => $p->id]) }}"
                                                class="font-medium text-sm text-gray-900 hover:text-indigo-600 block truncate">{{ $p->title }}</a>
                                            <div class="text-[11px] text-gray-400 truncate">/page/{{ $p->slug }}</div>
                                            <span class="inline-block mt-1 text-[10px] px-2 py-0.5 rounded-full {{ $p->trashed() ? 'bg-red-100 text-red-700' : ($p->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700') }}">
                                                {{ $p->trashed() ? 'Deleted' : ($p->is_active ? 'Live' : 'Draft') }}
                                            </span>
                                        </div>
                                        <div class="flex flex-col items-end gap-1 text-xs flex-shrink-0">
                                            @if (!$p->trashed())
                                                <a href="{{ route('admin.content.site.index', ['group' => 'dynamic-pages', 'page' => $p->id]) }}" class="text-indigo-600 hover:underline">Edit</a>
                                                <a href="{{ route('admin.pages.preview', $p->id) }}" target="_blank" class="text-blue-600 hover:underline">Preview</a>
                                                <form action="{{ route('admin.pages.destroy', $p) }}" method="POST" onsubmit="return confirm('Move this page to trash?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.pages.restore', $p->id) }}" method="POST">@csrf @method('PUT')<button class="text-emerald-600 hover:underline">Restore</button></form>
                                                <form action="{{ route('admin.pages.force-delete', $p->id) }}" method="POST" onsubmit="return confirm('Permanently delete?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Permanent</button></form>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            @empty
                                <li class="py-8 text-center text-gray-500 text-sm">No pages yet. Click "+ New Page".</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="lg:col-span-8 xl:col-span-9">
                    <div class="bg-white rounded-xl shadow p-6">
                        @if ($editingPage)
                            @include('admin.content.pages._form', ['page' => $editingPage, 'linkOptions' => $linkOptions, 'editingPageRevisions' => $editingPageRevisions])
                        @elseif ($creatingPage)
                            @include('admin.content.pages._form', ['page' => null, 'linkOptions' => $linkOptions])
                        @else
                            <div class="text-center py-16 text-gray-500">
                                <div class="text-4xl mb-3">📄</div>
                                <p class="font-medium text-gray-800">Select a page on the left to edit it, or create a new page.</p>
                                <p class="text-xs mt-2">Use the tabs above to edit your <strong>Homepage</strong>, <strong>Branding/Footer/Contact</strong>, and <strong>Listing Page Headings</strong>.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @else
            {{-- Section-Card Content Editor with Optional Split-Screen Live Preview --}}
            <div class="grid gap-6" :class="(showPreview && {{ $showPreviewToggle ? 'true' : 'false' }}) ? 'grid-cols-1 xl:grid-cols-12' : 'grid-cols-1 lg:grid-cols-12'">
                <!-- Left: Section Cards Form -->
                <div :class="(showPreview && {{ $showPreviewToggle ? 'true' : 'false' }}) ? 'xl:col-span-6' : 'lg:col-span-8'">
                    <form method="POST" action="{{ route('admin.content.site.update') }}" enctype="multipart/form-data"
                        id="siteContentForm"
                        @input="dirty = true; window.__cmsDirty = true" @change="dirty = true; window.__cmsDirty = true" @submit="dirty = false; window.__cmsDirty = false"
                        class="space-y-4 pb-24">
                        @csrf
                        <input type="hidden" name="group" value="{{ $groupKey }}">

                        @if (!empty($group['description']))
                            <p class="text-sm text-gray-600 bg-white rounded-xl shadow-sm p-4 border border-gray-100">{{ $group['description'] }}</p>
                        @endif

                        @foreach ($sections as $section)
                            @php
                                $sId = $section['id'];
                                $enabledKey = $section['enabled_key'] ?? null;
                                $enabledValue = $enabledKey ? ($values[$enabledKey] ?? '1') : null;
                                $enabledName = $enabledKey ? str_replace('.', '__', $enabledKey) : null;
                            @endphp
                            <div id="cms-card-{{ $sId }}" class="bg-white rounded-xl shadow-sm border transition"
                                :class="activeSection === '{{ $sId }}' ? 'border-indigo-400 ring-1 ring-indigo-200' : 'border-gray-200'">
                                <!-- Card Header -->
                                <div class="px-5 py-4 flex items-center justify-between gap-3 cursor-pointer select-none"
                                    @click="activeSection === '{{ $sId }}' ? activeSection = '' : focusSection('{{ $sId }}')">
                                    <div class="min-w-0">
                                        <h2 class="font-semibold text-gray-900">{{ $section['title'] }}</h2>
                                        @if (!empty($section['description']))
                                            <p class="text-xs text-gray-500 mt-0.5">{{ $section['description'] }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-3 flex-shrink-0" @click.stop>
                                        @if ($enabledKey)
                                            <label class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-600 cursor-pointer" title="Show or hide this section on the live website">
                                                <input type="hidden" name="content[{{ $enabledName }}]" value="0">
                                                <input type="checkbox" name="content[{{ $enabledName }}]" value="1"
                                                    @checked((string) $enabledValue === '1')
                                                    class="rounded border-gray-300 text-indigo-600">
                                                <span>Visible</span>
                                            </label>
                                        @endif
                                        @if ($showPreviewToggle)
                                            <button type="button" @click="showPreview = true; focusSection('{{ $sId }}')"
                                                class="text-[11px] px-2 py-1 rounded bg-gray-100 text-gray-600 hover:bg-indigo-50 hover:text-indigo-600" title="Scroll live preview to this section">
                                                Locate
                                            </button>
                                        @endif
                                        <button type="button" @click="activeSection === '{{ $sId }}' ? activeSection = '' : focusSection('{{ $sId }}')" class="text-gray-400">
                                            <svg class="w-5 h-5 transition-transform" :class="activeSection === '{{ $sId }}' ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>

                                <!-- Card Fields -->
                                <div x-show="activeSection === '{{ $sId }}'" x-cloak class="px-5 pb-5 pt-2 border-t border-gray-100 space-y-4">
                                    @if (!empty($section['manage_route']) && Route::has($section['manage_route']))
                                        <div class="bg-indigo-50 border border-indigo-100 rounded-lg px-3 py-2 flex items-center justify-between text-xs text-indigo-900">
                                            <span>Cards in this section load automatically from your database.</span>
                                            <a href="{{ route($section['manage_route']) }}" class="font-semibold text-indigo-700 hover:underline whitespace-nowrap ml-2">{{ $section['manage_label'] ?? 'Manage items →' }}</a>
                                        </div>
                                    @endif

                                    @foreach ($section['fields'] as $field)
                                        @php
                                            $key = $field['key'];
                                            if ($key === $enabledKey) continue;
                                            $type = $field['type'] ?? 'text';
                                            $nameKey = str_replace('.', '__', $key);
                                            $value = $values[$key] ?? ($field['default'] ?? '');
                                            $isChangedFromLive = (string) $value !== (string) ($publishedValues[$key] ?? ($field['default'] ?? ''));
                                        @endphp

                                        <div>
                                            <div class="flex items-center gap-2 mb-1">
                                                <label class="block text-sm font-medium text-gray-800">{{ $field['label'] }}</label>
                                                @if ($isChangedFromLive)
                                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 font-semibold">Draft</span>
                                                @endif
                                            </div>

                                            @if ($type === 'boolean')
                                                <label class="inline-flex items-center cursor-pointer">
                                                    <input type="hidden" name="content[{{ $nameKey }}]" value="0">
                                                    <input type="checkbox" name="content[{{ $nameKey }}]" value="1"
                                                        @checked((string) $value === '1')
                                                        class="rounded border-gray-300 text-indigo-600">
                                                    <span class="ml-2 text-sm text-gray-600">Enabled</span>
                                                </label>
                                            @elseif ($type === 'image')
                                                <div x-data="{ path: {{ json_encode((string) $value) }}, url: {{ json_encode(media_url($value)) }} }" class="flex flex-col sm:flex-row gap-4 items-start">
                                                    <img :src="url" alt="{{ $field['label'] }}" class="w-40 h-28 object-cover rounded-lg border bg-gray-100 flex-shrink-0">
                                                    <div class="space-y-2 flex-1">
                                                        <input type="hidden" name="content[{{ $nameKey }}]" x-model="path">
                                                        <div class="flex flex-wrap gap-2">
                                                            <button type="button"
                                                                @click="window.cmsPickImage(item => { path = item.path; url = item.url; dirty = true; window.__cmsDirty = true; })"
                                                                class="px-3 py-1.5 bg-indigo-50 text-indigo-700 border border-indigo-200 rounded-lg text-xs font-semibold hover:bg-indigo-100">
                                                                Choose / Upload Image
                                                            </button>
                                                            <button type="button" x-show="path" @click="path = ''; url = '{{ asset('images/placeholder.jpg') }}'; dirty = true; window.__cmsDirty = true;"
                                                                class="px-3 py-1.5 border border-gray-200 text-gray-600 rounded-lg text-xs hover:bg-gray-50">
                                                                Remove
                                                            </button>
                                                        </div>
                                                        <div>
                                                            <label class="block text-[11px] text-gray-400">Or upload directly:</label>
                                                            <input type="file" name="upload[{{ $nameKey }}]" accept="image/*" class="text-xs text-gray-500 mt-0.5">
                                                        </div>
                                                        @if (!empty($field['size_hint']))
                                                            <p class="text-[11px] text-gray-400">{{ $field['size_hint'] }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            @elseif ($type === 'textarea')
                                                <textarea name="content[{{ $nameKey }}]" rows="3" class="w-full rounded-lg border-gray-300 text-sm">{{ $value }}</textarea>
                                            @elseif ($type === 'number')
                                                <input type="number" name="content[{{ $nameKey }}]" value="{{ $value }}" class="w-48 rounded-lg border-gray-300 text-sm">
                                            @elseif ($type === 'url')
                                                <input type="text" name="content[{{ $nameKey }}]" value="{{ $value }}" list="cms-link-options"
                                                    placeholder="Pick a page or paste URL (e.g. /packages)"
                                                    class="w-full rounded-lg border-gray-300 text-sm">
                                            @else
                                                <input type="text" name="content[{{ $nameKey }}]" value="{{ $value }}" class="w-full rounded-lg border-gray-300 text-sm">
                                            @endif

                                            @if (!empty($field['hint']))
                                                <p class="text-[11px] text-gray-400 mt-1">{{ $field['hint'] }}</p>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        <!-- Sticky Bottom Save / Draft / Publish Bar -->
                        <div class="sticky bottom-4 z-30 bg-gray-900 text-white rounded-xl shadow-2xl px-5 py-3 flex flex-wrap justify-between items-center gap-3">
                            <div class="text-xs">
                                <span x-show="dirty" class="inline-flex items-center gap-1.5 text-amber-300 font-semibold">● Unsaved changes</span>
                                <span x-show="!dirty" class="text-gray-300">All edits saved</span>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button type="submit" name="action" value="draft"
                                    class="px-4 py-2 bg-white/10 hover:bg-white/20 text-white rounded-lg text-sm font-medium border border-white/20">
                                    Save Draft
                                </button>
                                <button type="submit" name="action" value="publish"
                                    class="px-5 py-2 bg-indigo-500 hover:bg-indigo-400 text-white rounded-lg text-sm font-semibold">
                                    Publish Live
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Readable Revision History -->
                    <div class="bg-white rounded-xl shadow p-5 mt-2">
                        <h2 class="text-base font-semibold text-gray-900 mb-1">Revision History</h2>
                        <p class="text-xs text-gray-500 mb-3">Every publish saves a snapshot showing exactly which fields changed.</p>
                        @forelse ($revisions as $revision)
                            <div class="py-3 border-b border-gray-100 last:border-0" x-data="{ openDiff: false }">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-gray-800">{{ $revision->created_at->format('M d, Y H:i') }}</div>
                                        <div class="text-xs text-gray-500">
                                            {{ $revision->user->name ?? 'Admin' }}
                                            @if (!empty($revision->changed_labels))
                                                — Changed: <span class="text-gray-700 font-medium">{{ implode(', ', array_slice($revision->changed_labels, 0, 5)) }}@if(count($revision->changed_labels) > 5) +{{ count($revision->changed_labels) - 5 }} more @endif</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 flex-shrink-0">
                                        <button type="button" @click="openDiff = !openDiff" class="text-xs text-indigo-600 hover:underline">Details</button>
                                        <form method="POST" action="{{ route('admin.content.site.restore', $revision) }}"
                                            onsubmit="return confirm('Restore this snapshot and publish it live?')">
                                            @csrf
                                            <button type="submit" class="text-xs px-3 py-1 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Restore</button>
                                        </form>
                                    </div>
                                </div>
                                <div x-show="openDiff" x-cloak class="mt-2 bg-gray-50 rounded-lg p-3 text-xs space-y-1 max-h-40 overflow-y-auto">
                                    @foreach ($revision->snapshot_array as $sKey => $sVal)
                                        @if (in_array($sKey, $revision->changed_keys_array ?? [], true))
                                            <div><strong>{{ \App\Models\SiteContent::labelFor($sKey) }}:</strong> <span class="text-gray-600">{{ \Illuminate\Support\Str::limit((string) $sVal, 120) ?: '(empty)' }}</span></div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">No published revisions yet.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Right: Live Preview Pane (Homepage) OR Quick Tips -->
                @if ($showPreviewToggle)
                    <div x-show="showPreview" x-cloak class="xl:col-span-6">
                        <div class="sticky top-4 bg-white rounded-xl shadow border border-gray-200 overflow-hidden flex flex-col h-[82vh]">
                            <div class="px-4 py-2.5 bg-gray-50 border-b flex items-center justify-between text-xs">
                                <span class="font-semibold text-gray-700">Live Preview @if($hasDraft)<span class="ml-1 px-1.5 py-0.5 rounded bg-amber-100 text-amber-800">Showing Draft</span>@endif</span>
                                <div class="flex items-center gap-1">
                                    <button type="button" @click="previewDevice = 'desktop'" :class="previewDevice === 'desktop' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600'" class="px-2.5 py-1 rounded border text-xs">Desktop</button>
                                    <button type="button" @click="previewDevice = 'mobile'" :class="previewDevice === 'mobile' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-600'" class="px-2.5 py-1 rounded border text-xs">Mobile</button>
                                    <button type="button" @click="$refs.previewFrame.contentWindow.location.reload()" class="px-2.5 py-1 rounded border bg-white text-gray-600 hover:bg-gray-100">↻</button>
                                </div>
                            </div>
                            <div class="flex-1 bg-gray-200 flex justify-center overflow-hidden p-2">
                                <iframe x-ref="previewFrame" src="{{ $previewUrl }}"
                                    class="bg-white rounded shadow h-full transition-all duration-300 border-0"
                                    :class="previewDevice === 'mobile' ? 'w-[390px]' : 'w-full'"></iframe>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="lg:col-span-4 space-y-4">
                        <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-5 text-sm text-indigo-900 space-y-2">
                            <h3 class="font-semibold">How This Works</h3>
                            <p>1. Open any section card on the left and update text, links, or images.</p>
                            <p>2. Click <strong>Save Draft</strong> to keep changes private while reviewing.</p>
                            <p>3. Click <strong>Publish Live</strong> when ready — every page using these settings updates immediately.</p>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>

    @include('admin.content.partials._media-picker')
    @include('admin.content.partials._link-datalist')

    <script>
        (function () {
            const form = document.getElementById('siteContentForm');
            if (!form) return;
            window.__cmsDirty = false;
            form.addEventListener('input', () => window.__cmsDirty = true);
            form.addEventListener('change', () => window.__cmsDirty = true);
            form.addEventListener('submit', () => window.__cmsDirty = false);
            window.addEventListener('beforeunload', (e) => {
                if (window.__cmsDirty) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });
        })();
    </script>
@endsection

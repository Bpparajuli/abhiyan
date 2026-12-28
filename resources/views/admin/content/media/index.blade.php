@extends('layouts.admin')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Media Library</h1>
            <p class="text-sm text-gray-500 mt-1">Upload and organize images once, then reuse them anywhere with the visual picker.</p>
        </div>
        <a href="{{ route('admin.content.site.index', ['group' => 'home']) }}"
            class="px-4 py-2 border border-indigo-600 text-indigo-600 rounded-lg hover:bg-indigo-50 text-sm font-medium">← Back to Site Editor</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Drag & Drop Uploader -->
        <div class="lg:col-span-1">
            <form method="POST" action="{{ route('admin.content.media.store') }}" enctype="multipart/form-data"
                x-data="{ dragging: false, count: 0 }"
                class="bg-white rounded-xl shadow p-5 space-y-4">
                @csrf
                <h2 class="text-base font-semibold text-gray-900">Upload Images</h2>
                <label
                    @dragover.prevent="dragging = true"
                    @dragleave.prevent="dragging = false"
                    @drop.prevent="dragging = false; $refs.fileInput.files = $event.dataTransfer.files; count = $refs.fileInput.files.length"
                    :class="dragging ? 'border-indigo-500 bg-indigo-50' : 'border-gray-300 bg-gray-50'"
                    class="block border-2 border-dashed rounded-xl p-6 text-center cursor-pointer transition">
                    <div class="text-3xl mb-1">📤</div>
                    <div class="text-sm font-medium text-gray-700">Drag &amp; drop or click</div>
                    <div class="text-xs text-gray-400 mt-1">JPG, PNG, WebP, GIF (max 8MB)</div>
                    <div x-show="count > 0" class="mt-2 text-xs text-indigo-600 font-semibold" x-text="count + ' file(s) selected'"></div>
                    <input type="file" name="files[]" multiple accept="image/*" required x-ref="fileInput" @change="count = $event.target.files.length" class="hidden">
                </label>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Folder</label>
                    <input type="text" name="folder" list="media-folders" placeholder="general" class="w-full rounded-lg border-gray-300 text-sm">
                    <datalist id="media-folders">
                        @foreach ($folders as $folder)
                            <option value="{{ $folder }}"></option>
                        @endforeach
                    </datalist>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1">Alt Text (helps SEO)</label>
                    <input type="text" name="alt" placeholder="Describe the photo" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <button type="submit" class="w-full px-4 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium text-sm">Upload</button>
            </form>
        </div>

        <!-- Grid -->
        <div class="lg:col-span-3 space-y-4">
            <form method="GET" class="bg-white rounded-xl shadow p-4 flex flex-wrap gap-3 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-xs text-gray-500 mb-1">Search</label>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search filename, description, folder" class="w-full rounded-lg border-gray-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Folder</label>
                    <select name="folder" class="rounded-lg border-gray-300 text-sm">
                        <option value="">All folders</option>
                        @foreach ($folders as $folder)
                            <option value="{{ $folder }}" @selected(request('folder') === $folder)>{{ $folder }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-gray-900 text-white rounded-lg text-sm">Filter</button>
                <a href="{{ route('admin.content.media.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 text-sm">Reset</a>
            </form>

            <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                @forelse ($media as $item)
                    @php $usages = $usageMap[$item->id] ?? []; @endphp
                    <div class="bg-white rounded-xl shadow overflow-hidden flex flex-col">
                        <div class="relative h-36 bg-gray-100">
                            <img src="{{ $item->url }}" alt="{{ $item->alt ?: $item->filename }}" class="w-full h-full object-cover" loading="lazy">
                            @if (!empty($usages))
                                <span title="Used in: {{ implode(', ', $usages) }}" class="absolute top-2 left-2 bg-emerald-600/90 text-white text-[10px] font-semibold px-2 py-0.5 rounded-full">
                                    Used ({{ count($usages) }})
                                </span>
                            @else
                                <span class="absolute top-2 left-2 bg-gray-900/70 text-white text-[10px] px-2 py-0.5 rounded-full">Unused</span>
                            @endif
                        </div>
                        <div class="p-3 space-y-2 flex-1 flex flex-col justify-between">
                            <div>
                                <p class="text-xs font-semibold text-gray-800 truncate" title="{{ $item->filename }}">{{ $item->filename }}</p>
                                <p class="text-[11px] text-gray-400">{{ $item->width ?? '?' }}×{{ $item->height ?? '?' }} • {{ $item->formatted_size }} • {{ $item->folder }}</p>
                            </div>

                            <form method="POST" action="{{ route('admin.content.media.alt', $item) }}" class="space-y-1">
                                @csrf
                                <input type="text" name="alt" value="{{ $item->alt }}" placeholder="Alt text" class="w-full text-xs rounded border-gray-300 py-1">
                                <input type="text" name="folder" value="{{ $item->folder }}" placeholder="Folder" class="w-full text-xs rounded border-gray-300 py-1">
                                <div class="flex gap-1 pt-1">
                                    <button type="submit" class="flex-1 text-xs px-2 py-1 bg-gray-100 hover:bg-gray-200 rounded font-medium">Save</button>
                                    @if (empty($usages))
                                        <button type="submit" form="del-media-{{ $item->id }}" class="text-xs px-2 py-1 text-red-600 hover:bg-red-50 rounded">Delete</button>
                                    @endif
                                </div>
                            </form>
                            @if (empty($usages))
                                <form id="del-media-{{ $item->id }}" method="POST" action="{{ route('admin.content.media.destroy', $item) }}" onsubmit="return confirm('Delete this image permanently?')">
                                    @csrf @method('DELETE')
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-gray-500 py-12 bg-white rounded-xl shadow">No images uploaded yet.</div>
                @endforelse
            </div>

            <div>{{ $media->links() }}</div>
        </div>
    </div>
@endsection

<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\MediaLibraryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function __construct(private readonly MediaLibraryService $mediaService)
    {
    }

    public function index(Request $request)
    {
        // Auto-discover any photos present in storage/app/public, public/uploads, or public/images.
        $this->mediaService->syncDiskFolders();

        $query = Media::query();

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('filename', 'like', "%{$q}%")
                    ->orWhere('title', 'like', "%{$q}%")
                    ->orWhere('alt', 'like', "%{$q}%")
                    ->orWhere('folder', 'like', "%{$q}%")
                    ->orWhere('path', 'like', "%{$q}%");
            });
        }

        if ($request->filled('folder')) {
            $query->where('folder', $request->get('folder'));
        }

        $media = $query->orderByDesc('created_at')->orderByDesc('id')->paginate(36)->withQueryString();
        $folderCounts = Media::query()
            ->selectRaw('folder, COUNT(*) as total')
            ->groupBy('folder')
            ->orderBy('folder')
            ->pluck('total', 'folder');
        $folders = $folderCounts->keys()->filter()->values();
        $totalCount = (int) $folderCounts->sum();

        $usageMap = [];
        foreach ($media as $item) {
            $usageMap[$item->id] = ($item->disk ?: 'public') === 'public'
                ? $this->mediaService->findUsages($item->path)
                : [];
        }

        return view('admin.content.media.index', compact('media', 'folders', 'folderCounts', 'totalCount', 'usageMap'));
    }

    /**
     * Manual rescan trigger after dropping files directly into server folders.
     */
    public function sync()
    {
        $added = $this->mediaService->syncDiskFolders();

        return back()->with('success', $added > 0
            ? "Synced {$added} new image(s) from your storage and upload folders."
            : 'All folder images are already synced in Media Library.');
    }

    /**
     * JSON endpoint backing the visual Media Picker modal everywhere in Admin.
     */
    public function picker(Request $request)
    {
        $this->mediaService->syncDiskFolders();

        $query = Media::query();

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('filename', 'like', "%{$q}%")
                    ->orWhere('title', 'like', "%{$q}%")
                    ->orWhere('alt', 'like', "%{$q}%")
                    ->orWhere('folder', 'like', "%{$q}%")
                    ->orWhere('path', 'like', "%{$q}%");
            });
        }

        if ($request->filled('folder')) {
            $query->where('folder', $request->get('folder'));
        }

        $items = $query->orderByDesc('created_at')->orderByDesc('id')->paginate(24);
        $folderCounts = Media::query()
            ->selectRaw('folder, COUNT(*) as total')
            ->groupBy('folder')
            ->orderBy('folder')
            ->pluck('total', 'folder');

        return response()->json([
            'items' => collect($items->items())->map(fn (Media $m) => $this->serializeMedia($m))->values(),
            'folders' => $folderCounts->keys()->filter()->values(),
            'folder_counts' => $folderCounts,
            'total' => $items->total(),
            'current_page' => $items->currentPage(),
            'last_page' => $items->lastPage(),
        ]);
    }

    /**
     * Ensure a selected gallery item (even from public/uploads or public/images)
     * has a ready-to-use copy on the `public` storage disk and return it as JSON.
     */
    public function select(Request $request)
    {
        $request->validate([
            'media_id' => 'required|integer|exists:media,id',
        ]);

        $media = Media::findOrFail((int) $request->input('media_id'));
        $publicMedia = $this->mediaService->ensureMediaOnPublicDisk($media);

        return response()->json([
            'item' => $this->serializeMedia($publicMedia),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'image|mimes:jpeg,png,jpg,webp,gif|max:8192',
            'alt' => 'nullable|string|max:255',
            'folder' => 'nullable|string|max:100',
        ]);

        $folder = $request->input('folder') ?: 'general';
        $uploaded = [];

        foreach ($request->file('files', []) as $file) {
            if (!$file || !$file->isValid()) {
                continue;
            }

            $path = $file->store('media', 'public');
            $dimensions = @getimagesize($file->getRealPath());

            $media = Media::create([
                'filename' => $file->getClientOriginalName(),
                'path' => $path,
                'disk' => 'public',
                'mime' => $file->getMimeType(),
                'size' => $file->getSize() ?: 0,
                'width' => $dimensions[0] ?? null,
                'height' => $dimensions[1] ?? null,
                'alt' => $request->input('alt'),
                'folder' => $folder,
                'created_by' => auth()->id(),
            ]);

            $uploaded[] = $this->serializeMedia($media);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'count' => count($uploaded),
                'items' => $uploaded,
            ]);
        }

        return back()->with('success', count($uploaded) . ' image(s) uploaded successfully.');
    }

    public function updateAlt(Request $request, Media $media)
    {
        $request->validate([
            'alt' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'folder' => 'nullable|string|max:100',
        ]);

        $media->update([
            'alt' => $request->input('alt'),
            'title' => $request->input('title'),
            'folder' => $request->input('folder') ?: $media->folder,
        ]);

        return back()->with('success', 'Image details updated.');
    }

    public function destroy(Media $media)
    {
        $disk = $media->disk ?: 'public';

        if ($disk === 'public') {
            $usages = $this->mediaService->findUsages($media->path);
            if (!empty($usages)) {
                return back()->with('error', 'This image is in use (' . implode(', ', $usages) . ') and cannot be deleted. Change or remove it from those locations first.');
            }
        }

        $absPath = $this->mediaService->absolutePath($media);
        $media->delete();

        if ($disk === 'public') {
            if ($media->path && Storage::disk('public')->exists($media->path)) {
                Storage::disk('public')->delete($media->path);
            }
        } elseif ($absPath && File::exists($absPath)) {
            File::delete($absPath);
        }

        return back()->with('success', 'Image deleted.');
    }

    private function serializeMedia(Media $m): array
    {
        return [
            'id' => $m->id,
            'filename' => $m->filename,
            'path' => $m->path,
            'disk' => $m->disk ?: 'public',
            'source' => $m->source_label,
            'url' => $m->url,
            'alt' => $m->alt ?? '',
            'folder' => $m->folder ?? 'general',
            'width' => $m->width,
            'height' => $m->height,
            'size' => $m->formatted_size,
        ];
    }
}

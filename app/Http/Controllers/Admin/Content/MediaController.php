<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::query();

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('filename', 'like', "%{$q}%")
                    ->orWhere('title', 'like', "%{$q}%")
                    ->orWhere('alt', 'like', "%{$q}%")
                    ->orWhere('folder', 'like', "%{$q}%");
            });
        }

        if ($request->filled('folder')) {
            $query->where('folder', $request->get('folder'));
        }

        $media = $query->latest()->paginate(24)->withQueryString();
        $folders = Media::query()->distinct()->pluck('folder')->filter()->values();

        $usageMap = [];
        foreach ($media as $item) {
            $usageMap[$item->id] = $this->findUsages($item->path);
        }

        return view('admin.content.media.index', compact('media', 'folders', 'usageMap'));
    }

    /**
     * JSON endpoint backing the visual Media Picker modal in Site Editor & Page Builder.
     */
    public function picker(Request $request)
    {
        $query = Media::query();

        if ($request->filled('q')) {
            $q = $request->get('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('filename', 'like', "%{$q}%")
                    ->orWhere('title', 'like', "%{$q}%")
                    ->orWhere('alt', 'like', "%{$q}%")
                    ->orWhere('folder', 'like', "%{$q}%");
            });
        }

        if ($request->filled('folder')) {
            $query->where('folder', $request->get('folder'));
        }

        $items = $query->latest()->paginate(24);
        $folders = Media::query()->distinct()->pluck('folder')->filter()->values();

        return response()->json([
            'items' => collect($items->items())->map(fn (Media $m) => [
                'id' => $m->id,
                'filename' => $m->filename,
                'path' => $m->path,
                'url' => $m->url,
                'alt' => $m->alt ?? '',
                'folder' => $m->folder ?? 'general',
                'width' => $m->width,
                'height' => $m->height,
                'size' => $m->formatted_size,
            ])->values(),
            'folders' => $folders,
            'current_page' => $items->currentPage(),
            'last_page' => $items->lastPage(),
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

            $uploaded[] = [
                'id' => $media->id,
                'filename' => $media->filename,
                'path' => $media->path,
                'url' => $media->url,
                'alt' => $media->alt ?? '',
                'folder' => $media->folder,
                'width' => $media->width,
                'height' => $media->height,
                'size' => $media->formatted_size,
            ];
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
        $usages = $this->findUsages($media->path);

        if (!empty($usages)) {
            return back()->with('error', 'This image is in use (' . implode(', ', $usages) . ') and cannot be deleted. Change or remove it from those locations first.');
        }

        $media->delete();

        if ($media->path && Storage::disk($media->disk ?: 'public')->exists($media->path)) {
            Storage::disk($media->disk ?: 'public')->delete($media->path);
        }

        return back()->with('success', 'Image deleted.');
    }

    /**
     * Find places referencing a media path so deletion stays safe.
     *
     * @return array<int,string>
     */
    protected function findUsages(string $path): array
    {
        $usages = [];

        if (\App\Models\SiteContent::where('value', $path)->exists()) {
            $usages[] = 'website content';
        }

        $checks = [
            ['packages', 'featured_image'],
            ['packages', 'social_image'],
            ['destinations', 'featured_image'],
            ['blog_posts', 'featured_image'],
            ['transports', 'featured_image'],
            ['hotels', 'featured_image'],
            ['rentals', 'featured_image'],
            ['guide_profiles', 'profile_image'],
            ['testimonials', 'customer_photo'],
            ['photos', 'image_path'],
            ['photos', 'thumbnail_path'],
        ];

        foreach ($checks as [$table, $column]) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, $column)) {
                try {
                    if (DB::table($table)->where($column, $path)->exists()) {
                        $usages[] = str_replace('_', ' ', $table);
                    }
                } catch (\Throwable $e) {
                    // ignore unexpected table errors
                }
            }
        }

        $jsonChecks = [
            ['packages', 'gallery_images'],
            ['destinations', 'gallery_images'],
            ['pages', 'sections'],
        ];

        foreach ($jsonChecks as [$table, $column]) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, $column)) {
                try {
                    foreach (DB::table($table)->whereNotNull($column)->pluck($column) as $raw) {
                        $normalized = str_replace('\\/', '/', (string) $raw);
                        if (str_contains($normalized, $path)) {
                            $usages[] = str_replace('_', ' ', $table);
                            break;
                        }
                    }
                } catch (\Throwable $e) {
                    // ignore
                }
            }
        }

        return array_values(array_unique($usages));
    }
}

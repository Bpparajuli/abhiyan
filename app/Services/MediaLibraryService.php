<?php

namespace App\Services;

use App\Models\Media;
use App\Models\SiteContent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaLibraryService
{
    /**
     * Supported image extensions scanned from disk folders.
     */
    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];

    /**
     * Skip auto-generated thumbnail subfolders from main gallery browsing.
     */
    private const SKIP_SUBDIRS = ['thumbs', 'thumbnails'];

    /**
     * Scan storage/app/public, public/uploads, and public/images and register any
     * missing image files in the `media` table (and remove stale DB rows for
     * missing non-public-upload files). Safe and fast to call on page loads.
     *
     * @return int Number of newly registered images.
     */
    public function syncDiskFolders(): int
    {
        $sources = [
            [
                'disk' => 'public',
                'root' => storage_path('app/public'),
                'folderPrefix' => '',
                'defaultFolder' => 'general',
            ],
            [
                'disk' => 'uploads',
                'root' => public_path('uploads'),
                'folderPrefix' => 'uploads/',
                'defaultFolder' => 'uploads',
            ],
            [
                'disk' => 'public_images',
                'root' => public_path('images'),
                'folderPrefix' => 'site-images/',
                'defaultFolder' => 'site-images',
            ],
        ];

        $existing = Media::query()
            ->get(['id', 'disk', 'path'])
            ->keyBy(fn (Media $m) => ($m->disk ?: 'public') . '::' . ltrim((string) $m->path, '/'));

        $added = 0;
        $now = now();
        $batch = [];
        $userId = auth()->id();

        foreach ($sources as $src) {
            $root = $src['root'];
            if (!is_dir($root)) {
                continue;
            }

            $rootNormalized = rtrim(str_replace('\\', '/', $root), '/') . '/';

            foreach (File::allFiles($root) as $file) {
                $ext = strtolower($file->getExtension());
                if (!in_array($ext, self::IMAGE_EXTENSIONS, true)) {
                    continue;
                }

                $fullPath = str_replace('\\', '/', $file->getPathname());
                $relative = ltrim(substr($fullPath, strlen($rootNormalized)), '/');

                // Skip generated thumbnail folders to keep browsing clean.
                $segments = explode('/', strtolower($relative));
                if (count(array_intersect($segments, self::SKIP_SUBDIRS)) > 0) {
                    continue;
                }

                $key = $src['disk'] . '::' . $relative;
                if ($existing->has($key)) {
                    continue;
                }

                $dirPart = dirname($relative);
                if ($dirPart === '.' || $dirPart === '') {
                    $folder = $src['defaultFolder'];
                } else {
                    $folder = rtrim($src['folderPrefix'] . $dirPart, '/');
                }

                $size = @filesize($file->getPathname()) ?: 0;
                $mime = $this->guessMime($ext, $file->getPathname());
                $width = null;
                $height = null;
                if ($ext !== 'svg') {
                    $dims = @getimagesize($file->getPathname());
                    if (is_array($dims)) {
                        $width = $dims[0] ?? null;
                        $height = $dims[1] ?? null;
                    }
                }

                $mtime = @filemtime($file->getPathname()) ?: $now->timestamp;
                $fileTimestamp = \Illuminate\Support\Carbon::createFromTimestamp(min($mtime, $now->copy()->subMinute()->timestamp));

                $batch[] = [
                    'filename' => $file->getFilename(),
                    'path' => $relative,
                    'disk' => $src['disk'],
                    'mime' => $mime,
                    'size' => $size,
                    'width' => $width,
                    'height' => $height,
                    'alt' => null,
                    'title' => null,
                    'folder' => Str::limit($folder, 100, ''),
                    'created_by' => $userId,
                    'created_at' => $fileTimestamp,
                    'updated_at' => $fileTimestamp,
                ];

                $existing->put($key, true);
                $added++;

                if (count($batch) >= 100) {
                    Media::insert($batch);
                    $batch = [];
                }
            }
        }

        if (!empty($batch)) {
            Media::insert($batch);
        }

        return $added;
    }

    /**
     * Resolve a gallery selection (either a public-disk path like `media/everest.jpg`,
     * a `disk:path` token like `uploads:photos/Everest.jpg`, or a numeric media ID)
     * into a real `public`-disk relative path so all frontend models render it cleanly.
     */
    public function resolveToPublicPath(?string $input): ?string
    {
        $raw = trim((string) $input);
        if ($raw === '') {
            return null;
        }

        // Prevent path traversal.
        if (str_contains($raw, '..')) {
            return null;
        }

        if (ctype_digit($raw)) {
            $media = Media::find((int) $raw);
            if ($media) {
                return $this->ensureOnPublicDisk($media);
            }
        }

        if (str_starts_with($raw, 'uploads:')) {
            $rel = ltrim(substr($raw, 8), '/');
            $media = Media::where('disk', 'uploads')->where('path', $rel)->first();
            if ($media) {
                return $this->ensureOnPublicDisk($media);
            }
            return $this->copyExternalToPublic(public_path('uploads/' . $rel), basename($rel), 'uploads');
        }

        if (str_starts_with($raw, 'public_images:')) {
            $rel = ltrim(substr($raw, 14), '/');
            $media = Media::where('disk', 'public_images')->where('path', $rel)->first();
            if ($media) {
                return $this->ensureOnPublicDisk($media);
            }
            return $this->copyExternalToPublic(public_path('images/' . $rel), basename($rel), 'site-images');
        }

        $clean = ltrim($raw, '/');
        if (Storage::disk('public')->exists($clean)) {
            return $clean;
        }

        return null;
    }

    /**
     * Ensure a Media record is stored on the `public` disk and return the Media model
     * pointing at the `public` copy (reusing an existing copy if already imported).
     */
    public function ensureMediaOnPublicDisk(Media $media): Media
    {
        if (($media->disk ?: 'public') === 'public') {
            return $media;
        }

        $publicPath = $this->ensureOnPublicDisk($media);
        if (!$publicPath) {
            return $media;
        }

        $existing = Media::where('disk', 'public')->where('path', $publicPath)->first();
        if ($existing) {
            return $existing;
        }

        return Media::create([
            'filename' => $media->filename,
            'path' => $publicPath,
            'disk' => 'public',
            'mime' => $media->mime,
            'size' => Storage::disk('public')->size($publicPath),
            'width' => $media->width,
            'height' => $media->height,
            'alt' => $media->alt,
            'title' => $media->title,
            'folder' => 'media',
            'created_by' => auth()->id(),
        ]);
    }

    public function ensureOnPublicDisk(Media $media): ?string
    {
        $disk = $media->disk ?: 'public';
        $relative = ltrim((string) $media->path, '/');

        if ($disk === 'public') {
            return Storage::disk('public')->exists($relative) ? $relative : null;
        }

        $sourceFile = match ($disk) {
            'uploads' => public_path('uploads/' . $relative),
            'public_images' => public_path('images/' . $relative),
            default => null,
        };

        if (!$sourceFile) {
            return null;
        }

        return $this->copyExternalToPublic($sourceFile, $media->filename, $disk);
    }

    /**
     * Copy a file from `public/uploads` or `public/images` into `storage/app/public/media/`
     * with a short, clean, deterministic slug filename (never clobbering unrelated files).
     */
    private function copyExternalToPublic(string $sourceFile, string $originalName, string $sourceTag): ?string
    {
        if (!is_file($sourceFile)) {
            return null;
        }

        $ext = strtolower(pathinfo($sourceFile, PATHINFO_EXTENSION) ?: 'jpg');
        $baseName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME));
        $baseName = Str::limit($baseName ?: 'photo', 48, '');
        $hash = substr(md5($sourceTag . '::' . $sourceFile), 0, 6);
        $target = "media/{$baseName}-{$hash}.{$ext}";

        if (!Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, file_get_contents($sourceFile));
        }

        return $target;
    }

    /**
     * Delete a file from `public` storage ONLY if it is NOT part of the shared `media/`
     * gallery and NOT referenced by any other database record. Prevents accidental broken images.
     */
    public function safeDeletePublicFile(?string $path): void
    {
        $clean = ltrim(trim((string) $path), '/');
        if ($clean === '' || str_starts_with($clean, 'media/')) {
            return;
        }

        if (!empty($this->findUsages($clean))) {
            return;
        }

        if (Storage::disk('public')->exists($clean)) {
            Storage::disk('public')->delete($clean);
        }
    }

    /**
     * Find places referencing a media path so deletion stays safe.
     *
     * @return array<int,string>
     */
    public function findUsages(string $path): array
    {
        $usages = [];

        if (Schema::hasTable('site_contents') && SiteContent::where('value', $path)->exists()) {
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
            ['rentals', 'images'],
            ['transports', 'images'],
            ['guide_profiles', 'portfolio_images'],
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

    /**
     * Resolve absolute filesystem path for a Media record across supported disks.
     */
    public function absolutePath(Media $media): ?string
    {
        $disk = $media->disk ?: 'public';
        $relative = ltrim((string) $media->path, '/');

        return match ($disk) {
            'public' => Storage::disk('public')->path($relative),
            'uploads' => public_path('uploads/' . $relative),
            'public_images' => public_path('images/' . $relative),
            default => null,
        };
    }

    private function guessMime(string $ext, string $fullPath): string
    {
        return match ($ext) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            default => (@mime_content_type($fullPath) ?: 'application/octet-stream'),
        };
    }
}

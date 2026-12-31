<?php

namespace App\Console\Commands;

use App\Models\Media;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ConsolidateMedia extends Command
{
    protected $signature = 'media:consolidate
        {--apply : Actually copy/merge files into storage/app/public/media and update database paths}
        {--delete-sources : After --apply, delete migrated source files from public/uploads and storage/app/public/images}';

    protected $description = 'Inspect and safely consolidate images from public/uploads, storage/app/public/images, and public/images into storage/app/public/media';

    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];

    private const TABLE_COLUMNS = [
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
        ['site_contents', 'value'],
    ];

    private const JSON_COLUMNS = [
        ['packages', 'gallery_images'],
        ['destinations', 'gallery_images'],
        ['rentals', 'images'],
        ['transports', 'images'],
        ['guide_profiles', 'portfolio_images'],
        ['pages', 'sections'],
    ];

    public function handle(): int
    {
        $apply = (bool) $this->option('apply');
        $deleteSources = (bool) $this->option('delete-sources');

        if ($deleteSources && !$apply) {
            $this->error('--delete-sources requires --apply.');
            return self::FAILURE;
        }

        $this->info($apply
            ? 'Running media consolidation (--apply)...'
            : 'Running DRY RUN preview (no files or DB rows will be modified). Pass --apply to execute.');

        $canonicalRoot = storage_path('app/public/media');
        if ($apply && !is_dir($canonicalRoot)) {
            File::makeDirectory($canonicalRoot, 0755, true);
        }

        // 1. Index existing canonical files in storage/app/public/media by MD5 hash.
        $canonicalByHash = [];
        if (is_dir($canonicalRoot)) {
            $rootNorm = rtrim(str_replace('\\', '/', $canonicalRoot), '/') . '/';
            foreach (File::allFiles($canonicalRoot) as $file) {
                $ext = strtolower($file->getExtension());
                if (!in_array($ext, self::IMAGE_EXTENSIONS, true)) {
                    continue;
                }
                $rel = 'media/' . ltrim(substr(str_replace('\\', '/', $file->getPathname()), strlen($rootNorm)), '/');
                $hash = md5_file($file->getPathname());
                $canonicalByHash[$hash] ??= $rel;
            }
        }

        // 2. Gather candidate sources (leaving public/images intact as zero-symlink static fallback).
        $sources = [
            ['label' => 'storage/app/public/images', 'disk' => 'public', 'root' => storage_path('app/public/images'), 'prefix' => 'images/', 'targetSub' => ''],
            ['label' => 'public/uploads', 'disk' => 'uploads', 'root' => public_path('uploads'), 'prefix' => '', 'targetSub' => 'uploads'],
        ];

        $plan = [];
        $dupCount = 0;
        $copyCount = 0;
        $totalBytes = 0;

        foreach ($sources as $src) {
            if (!is_dir($src['root'])) {
                continue;
            }
            $rootNorm = rtrim(str_replace('\\', '/', $src['root']), '/') . '/';
            foreach (File::allFiles($src['root']) as $file) {
                $ext = strtolower($file->getExtension());
                if (!in_array($ext, self::IMAGE_EXTENSIONS, true)) {
                    continue;
                }

                $full = str_replace('\\', '/', $file->getPathname());
                $rel = ltrim(substr($full, strlen($rootNorm)), '/');
                $hash = md5_file($full);
                $size = $file->getSize();
                $totalBytes += $size;

                if (isset($canonicalByHash[$hash])) {
                    $dupCount++;
                    $plan[] = [
                        'action' => 'dedupe',
                        'source' => $full,
                        'source_disk' => $src['disk'],
                        'source_rel' => $src['prefix'] . $rel,
                        'target_rel' => $canonicalByHash[$hash],
                        'size' => $size,
                        'filename' => $file->getFilename(),
                    ];
                } else {
                    $base = Str::limit(Str::slug(pathinfo($file->getFilename(), PATHINFO_FILENAME)) ?: 'image', 48, '');
                    $shortHash = substr($hash, 0, 6);
                    $sub = $src['targetSub'] !== '' ? $src['targetSub'] . '/' : '';
                    $targetRel = "media/{$sub}{$base}-{$shortHash}.{$ext}";
                    $canonicalByHash[$hash] = $targetRel;
                    $copyCount++;
                    $plan[] = [
                        'action' => 'copy',
                        'source' => $full,
                        'source_disk' => $src['disk'],
                        'source_rel' => $src['prefix'] . $rel,
                        'target_rel' => $targetRel,
                        'size' => $size,
                        'filename' => $file->getFilename(),
                    ];
                }
            }
        }

        $this->table(
            ['Metric', 'Value'],
            [
                ['Files scanned (uploads + storage/images)', count($plan)],
                ['Total scanned size', number_format($totalBytes / 1048576, 2) . ' MB'],
                ['New unique files to copy into storage/app/public/media', $copyCount],
                ['Exact duplicates to reuse (skip copy)', $dupCount],
            ]
        );

        if (!$apply) {
            $this->info('Preview complete. Keep public/images/placeholder.jpg as fallback.');
            $this->info('To run the merge against your active DB: php artisan media:consolidate --apply');
            $this->info('To also remove migrated source files after verifying: php artisan media:consolidate --apply --delete-sources');
            return self::SUCCESS;
        }

        $replaceMap = [];
        foreach ($plan as $entry) {
            if ($entry['action'] === 'copy') {
                Storage::disk('public')->put($entry['target_rel'], File::get($entry['source']));
            }

            if ($entry['source_disk'] === 'public') {
                $replaceMap[$entry['source_rel']] = $entry['target_rel'];
            }
        }

        $dbUpdates = 0;
        if (!empty($replaceMap)) {
            $dbUpdates = $this->updateDatabaseReferences($replaceMap);
        }

        // Update Media table entries pointing to migrated files.
        $mediaUpdated = 0;
        if (Schema::hasTable('media')) {
            foreach ($plan as $entry) {
                $disk = $entry['source_disk'];
                $oldPath = $entry['source_rel'];
                $row = Media::where('disk', $disk)->where('path', $oldPath)->first();
                if ($row) {
                    $existingCanonical = Media::where('disk', 'public')->where('path', $entry['target_rel'])->first();
                    if ($existingCanonical && $existingCanonical->id !== $row->id) {
                        $row->delete();
                    } else {
                        $row->update([
                            'disk' => 'public',
                            'path' => $entry['target_rel'],
                            'folder' => dirname($entry['target_rel']),
                        ]);
                    }
                    $mediaUpdated++;
                }
            }
        }

        if ($deleteSources) {
            foreach ($plan as $entry) {
                if (is_file($entry['source'])) {
                    File::delete($entry['source']);
                }
            }
            $this->removeEmptyDirs(public_path('uploads'));
            $this->removeEmptyDirs(storage_path('app/public/images'));
        }

        $this->info("Done! Copied {$copyCount} unique file(s), deduplicated {$dupCount}, updated {$dbUpdates} DB path(s) and {$mediaUpdated} media record(s).");
        if ($deleteSources) {
            $this->warn('Reminder: Update any hardcoded asset(\'storage/images/...\') references in Blade views (e.g. home/index.blade.php) to media_url(...) or the new media/ paths.');
        }
        return self::SUCCESS;
    }

    private function updateDatabaseReferences(array $replaceMap): int
    {
        $updated = 0;

        DB::transaction(function () use ($replaceMap, &$updated) {
            foreach (self::TABLE_COLUMNS as [$table, $column]) {
                if (!Schema::hasTable($table) || !Schema::hasColumn($table, $column)) {
                    continue;
                }
                foreach ($replaceMap as $from => $to) {
                    $count = DB::table($table)->where($column, $from)->update([$column => $to]);
                    $updated += $count;
                }
            }

            foreach (self::JSON_COLUMNS as [$table, $column]) {
                if (!Schema::hasTable($table) || !Schema::hasColumn($table, $column)) {
                    continue;
                }
                $rows = DB::table($table)->whereNotNull($column)->select('id', $column)->get();
                foreach ($rows as $row) {
                    $raw = (string) $row->{$column};
                    $changed = false;
                    $next = $raw;
                    foreach ($replaceMap as $from => $to) {
                        $escapedFrom = str_replace('/', '\\/', $from);
                        $escapedTo = str_replace('/', '\\/', $to);
                        if (str_contains($next, $from)) {
                            $next = str_replace($from, $to, $next);
                            $changed = true;
                        }
                        if (str_contains($next, $escapedFrom)) {
                            $next = str_replace($escapedFrom, $escapedTo, $next);
                            $changed = true;
                        }
                    }
                    if ($changed) {
                        DB::table($table)->where('id', $row->id)->update([$column => $next]);
                        $updated++;
                    }
                }
            }
        });

        return $updated;
    }

    private function removeEmptyDirs(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }
        foreach (File::directories($dir) as $sub) {
            $this->removeEmptyDirs($sub);
        }
        if (count(File::allFiles($dir)) === 0 && count(File::directories($dir)) === 0) {
            @rmdir($dir);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Travel\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/destinations.json');
        if (!file_exists($path)) {
            $this->command?->warn('destinations.json not found — skipping DestinationSeeder.');
            return;
        }

        $rows = json_decode((string) file_get_contents($path), true) ?: [];
        $refToId = [];

        // Pass 1: Create or update every destination without parent_id first.
        foreach ($rows as $row) {
            $destination = Destination::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'parent_id' => null,
                    'name' => $row['name'],
                    'type' => $row['type'] ?? null,
                    'classification' => $row['classification'] ?? 'domestic',
                    'country_code' => $row['country_code'] ?? null,
                    'short_description' => $row['short_description'] ?? null,
                    'full_description' => $row['full_description'] ?? null,
                    'featured_image' => $row['featured_image'] ?? null,
                    'gallery_images' => $row['gallery_images'] ?? [],
                    'seo_title' => $row['seo_title'] ?? null,
                    'seo_description' => $row['seo_description'] ?? null,
                    'seo_keywords' => $row['seo_keywords'] ?? null,
                    'is_active' => (bool) ($row['is_active'] ?? true),
                    'is_featured' => (bool) ($row['is_featured'] ?? false),
                    'display_order' => (int) ($row['display_order'] ?? 0),
                ]
            );

            $refToId[(int) $row['ref_id']] = $destination->id;
        }

        // Pass 2: Attach parent hierarchy cleanly using ref_id => real id map.
        foreach ($rows as $row) {
            $parentRef = $row['parent_ref_id'] ?? null;
            if ($parentRef && isset($refToId[(int) $parentRef], $refToId[(int) $row['ref_id']])) {
                Destination::where('id', $refToId[(int) $row['ref_id']])
                    ->update(['parent_id' => $refToId[(int) $parentRef]]);
            }
        }
    }
}

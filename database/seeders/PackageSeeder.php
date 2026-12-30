<?php

namespace Database\Seeders;

use App\Models\Travel\Destination;
use App\Models\Travel\Package;
use App\Models\User;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('seeders/data/packages.json');
        if (!file_exists($path)) {
            $this->command?->warn('packages.json not found — skipping PackageSeeder.');
            return;
        }

        $ownerId = User::whereIn('role', ['super_admin', 'admin'])->orderBy('id')->value('id')
            ?? User::orderBy('id')->value('id')
            ?? 1;

        $destIdsBySlug = Destination::pluck('id', 'slug')->all();
        $rows = json_decode((string) file_get_contents($path), true) ?: [];

        foreach ($rows as $row) {
            $package = Package::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'name' => $row['name'],
                    'short_description' => $row['short_description'],
                    'full_description' => $row['full_description'],
                    'destination' => $row['destination'],
                    'category' => $row['category'] ?? 'Trekking',
                    'tour_type' => $row['tour_type'] ?? 'group',
                    'duration_days' => (int) ($row['duration_days'] ?? 7),
                    'duration_nights' => (int) ($row['duration_nights'] ?? 6),
                    'price' => (float) ($row['price'] ?? 0),
                    'discount_price' => isset($row['discount_price']) && $row['discount_price'] !== null ? (float) $row['discount_price'] : null,
                    'currency' => $row['currency'] ?? 'USD',
                    'is_price_on_request' => (bool) ($row['is_price_on_request'] ?? false),
                    'featured_image' => $row['featured_image'] ?? 'packages/default.jpg',
                    'gallery_images' => $row['gallery_images'] ?? [],
                    'itinerary' => $row['itinerary'] ?? [],
                    'inclusions' => $row['inclusions'] ?? [],
                    'exclusions' => $row['exclusions'] ?? [],
                    'is_featured' => (bool) ($row['is_featured'] ?? false),
                    'is_active' => (bool) ($row['is_active'] ?? true),
                    'status' => $row['status'] ?? 'active',
                    'max_group_size' => $row['max_group_size'] ?? 12,
                    'min_group_size' => $row['min_group_size'] ?? 1,
                    'difficulty_level' => $row['difficulty_level'] ?? 'moderate',
                    'best_season' => $row['best_season'] ?? ['Spring', 'Autumn'],
                    'important_notes' => $row['important_notes'] ?? null,
                    'seo_title' => $row['seo_title'] ?? null,
                    'meta_description' => $row['meta_description'] ?? null,
                    'created_by' => $ownerId,
                    'updated_by' => $ownerId,
                ]
            );

            $slugs = (array) ($row['destination_slugs'] ?? []);
            $syncData = [];
            $primarySlug = count($slugs) > 1 ? end($slugs) : ($slugs[0] ?? null);
            foreach ($slugs as $destSlug) {
                if (isset($destIdsBySlug[$destSlug])) {
                    $syncData[$destIdsBySlug[$destSlug]] = ['is_primary' => $destSlug === $primarySlug];
                }
            }
            if (!empty($syncData)) {
                $package->destinations()->sync($syncData);
            }
        }
    }
}

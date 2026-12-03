<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class DownloadTravelImages extends Command
{
    protected $signature = 'travel:download-images';
    protected $description = 'Download 20 travel images for placeholder/default use';

    protected $images = [
        ['url' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4', 'file' => 'hero-everest.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1585409677983-0f6c41ca9c3b', 'file' => 'annapurna.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1551632811-561732d1e306', 'file' => 'hiking-guide.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa', 'file' => 'gear-equipment.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70', 'file' => 'transport-car.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945', 'file' => 'hotel-luxury.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1551882547-ff40c63fe5fa', 'file' => 'hotel-resort.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9', 'file' => 'hotel-boutique.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b', 'file' => 'pokhara-lake.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c', 'file' => 'dubai-city.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1528127269322-539801943592', 'file' => 'thailand-beach.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1528360983277-13d401cdc186', 'file' => 'bali-temple.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1545569341-9eb8b30979d9', 'file' => 'japan-mountain.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1559592413-7cec4d0cae2b', 'file' => 'bhutan-monastery.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1486312338219-ce68d2c6f44d', 'file' => 'ai-planning.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1483728642387-6c3bdd6c93e5', 'file' => 'weather-clouds.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1518186285589-2f7649de83e0', 'file' => 'currency-money.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1559526324-4b87b5e36e44', 'file' => 'passport-visa.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1445019980597-93fa8acb246c', 'file' => 'wildlife-safari.jpg'],
        ['url' => 'https://images.unsplash.com/photo-1595872018818-97555653a011', 'file' => 'mustang-desert.jpg'],
    ];

    public function handle()
    {
        $this->info('Downloading travel images...');

        $disk = Storage::disk('public');
        if (!$disk->exists('images')) {
            $disk->makeDirectory('images');
        }

        foreach ($this->images as $image) {
            $filePath = 'images/' . $image['file'];
            if ($disk->exists($filePath)) {
                $this->warn('Already exists: ' . $image['file']);
                continue;
            }

            $this->info('Downloading: ' . $image['file'] . '...');
            try {
                $url = $image['url'] . '?w=1200&q=80';
                $response = Http::timeout(30)->get($url);
                if ($response->successful()) {
                    $disk->put($filePath, $response->body());
                    $this->info('  ✓ Saved: ' . $image['file']);
                } else {
                    $this->error('  ✗ Failed: HTTP ' . $response->status());
                }
            } catch (\Exception $e) {
                $this->error('  ✗ Error: ' . $e->getMessage());
            }
        }

        $this->info('Done! Images saved to storage/app/public/images/');
        $this->warn('Run: php artisan storage:link (if not already done)');
    }
}

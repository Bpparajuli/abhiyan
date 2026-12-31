<?php

namespace App\Http\Controllers\Admin\Travel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PackageRequest;
use App\Models\Travel\Destination;
use App\Models\Travel\Package;
use App\Services\MediaLibraryService;
use Illuminate\Support\Str;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with(['creator', 'destinations'])
            ->withTrashed()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.travel.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.travel.packages.create', [
            'destinationOptions' => Destination::treeOptions(),
            'selectedDestinations' => [],
            'primaryDestination' => null,
        ]);
    }

    public function store(PackageRequest $request)
    {
        $data = $this->prepareData($request);
        $data['created_by'] = auth()->id();
        $mediaService = app(MediaLibraryService::class);
        $data['featured_image'] = $request->hasFile('featured_image')
            ? $request->file('featured_image')->store('packages', 'public')
            : ($mediaService->resolveToPublicPath($request->input('featured_image_selected')) ?: 'packages/default.jpg');

        if ($request->hasFile('social_image')) {
            $data['social_image'] = $request->file('social_image')->store('packages/social', 'public');
        } elseif ($selectedSocial = $mediaService->resolveToPublicPath($request->input('social_image_selected'))) {
            $data['social_image'] = $selectedSocial;
        }

        [$gallery, $meta] = $this->handleGallery($request, null);
        $data['gallery_images'] = $gallery ?: null;
        $data['gallery_meta'] = $meta ?: null;

        $package = Package::create($data);
        $this->syncDestinations($package, $request);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package created successfully.');
    }

    public function show(Package $package)
    {
        return view('admin.travel.packages.show', compact('package'));
    }

    public function edit(Package $package)
    {
        $package->load('destinations');

        return view('admin.travel.packages.edit', [
            'package' => $package,
            'destinationOptions' => Destination::treeOptions(),
            'selectedDestinations' => $package->destinations->pluck('id')->all(),
            'primaryDestination' => optional($package->destinations->firstWhere('pivot.is_primary', true))->id,
        ]);
    }

    public function update(PackageRequest $request, Package $package)
    {
        $data = $this->prepareData($request, $package);
        $data['updated_by'] = auth()->id();

        $mediaService = app(MediaLibraryService::class);
        if ($request->hasFile('featured_image')) {
            $mediaService->safeDeletePublicFile($package->featured_image);
            $data['featured_image'] = $request->file('featured_image')->store('packages', 'public');
        } elseif ($selectedFeatured = $mediaService->resolveToPublicPath($request->input('featured_image_selected'))) {
            $mediaService->safeDeletePublicFile($package->featured_image);
            $data['featured_image'] = $selectedFeatured;
        }

        if ($request->hasFile('social_image')) {
            $mediaService->safeDeletePublicFile($package->social_image);
            $data['social_image'] = $request->file('social_image')->store('packages/social', 'public');
        } elseif ($selectedSocial = $mediaService->resolveToPublicPath($request->input('social_image_selected'))) {
            $mediaService->safeDeletePublicFile($package->social_image);
            $data['social_image'] = $selectedSocial;
        }

        [$gallery, $meta] = $this->handleGallery($request, $package);
        $data['gallery_images'] = $gallery ?: null;
        $data['gallery_meta'] = $meta ?: null;

        $package->update($data);
        $this->syncDestinations($package, $request);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package updated successfully.');
    }

    public function destroy(Package $package)
    {
        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package moved to trash.');
    }

    public function restore($id)
    {
        $package = Package::withTrashed()->findOrFail($id);
        $package->restore();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package restored successfully.');
    }

    public function forceDelete($id)
    {
        $package = Package::withTrashed()->findOrFail($id);

        $mediaService = app(MediaLibraryService::class);
        $mediaService->safeDeletePublicFile($package->featured_image);
        $mediaService->safeDeletePublicFile($package->social_image);
        foreach ($package->gallery_images ?? [] as $image) {
            $mediaService->safeDeletePublicFile($image);
        }

        $package->forceDelete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package permanently deleted.');
    }

    private function prepareData(PackageRequest $request, ?Package $package = null): array
    {
        $data = $request->validated();

        $handled = [
            'slug', 'featured_image', 'featured_image_selected', 'social_image', 'social_image_selected',
            'gallery_images', 'gallery_images_selected', 'gallery_captions',
            'new_gallery_captions', 'remove_gallery', 'destinations', 'primary_destination',
            'itinerary', 'inclusions', 'exclusions', 'faqs', 'status', 'is_active', 'is_featured',
            'traveler_types', 'activities', 'best_season', 'is_price_on_request',
        ];
        foreach ($handled as $key) {
            unset($data[$key]);
        }

        $data['slug'] = Str::slug($request->input('slug') ?: $request->input('name'));

        $status = $request->input('status');
        if (!$status) {
            $status = $request->boolean('is_active') ? 'published' : 'inactive';
        }
        $data['status'] = $status;
        $data['is_active'] = $status === 'published';
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_price_on_request'] = $request->boolean('is_price_on_request');

        $data['duration_nights'] = max(0, (int) $request->input('duration_days') - 1);
        $data['currency'] = $request->input('currency') ?: 'USD';
        $data['price'] = $data['price'] ?? 0;

        if ($data['is_price_on_request']) {
            $data['discount_price'] = null;
        }

        $data['best_season'] = array_values((array) $request->input('best_season', []));
        $data['traveler_types'] = array_values(array_filter((array) $request->input('traveler_types', [])));
        $data['activities'] = array_values(array_filter((array) $request->input('activities', [])));
        $data['itinerary'] = $this->normalizeItinerary($request->input('itinerary'));
        $data['faqs'] = $this->normalizeFaqs($request->input('faqs'));
        $data['inclusions'] = $this->toLines($request->input('inclusions'));
        $data['exclusions'] = $this->toLines($request->input('exclusions'));

        $primary = $request->input('primary_destination');
        if ($primary && ($primaryDestination = Destination::find($primary))) {
            $data['destination'] = $primaryDestination->name;
        } elseif (empty($data['destination'])) {
            $data['destination'] = 'Various';
        }

        return $data;
    }

    private function normalizeItinerary($input): array
    {
        if (is_string($input)) {
            $decoded = json_decode($input, true);
            $input = is_array($decoded) ? $decoded : [];
        }

        if (!is_array($input)) {
            return [];
        }

        $days = [];
        $number = 1;

        foreach ($input as $row) {
            if (!is_array($row)) {
                continue;
            }

            $title = $this->clean($row['title'] ?? $row['day_title'] ?? '');
            $description = $this->clean($row['description'] ?? $row['day_desc'] ?? '');
            $activities = $this->clean($row['activities'] ?? '');
            $accommodation = $this->clean($row['accommodation'] ?? '');
            $meals = $this->clean($row['meals'] ?? '');
            $location = $this->clean($row['location'] ?? '');

            if ($title === '' && $description === '' && $activities === '' && $accommodation === '' && $meals === '' && $location === '') {
                continue;
            }

            $days[] = [
                'day' => $number++,
                'title' => $title,
                'description' => $description,
                'activities' => $activities,
                'accommodation' => $accommodation,
                'meals' => $meals,
                'location' => $location,
            ];
        }

        return $days;
    }

    private function normalizeFaqs($input): array
    {
        if (is_string($input)) {
            $decoded = json_decode($input, true);
            $input = is_array($decoded) ? $decoded : [];
        }

        if (!is_array($input)) {
            return [];
        }

        $faqs = [];

        foreach ($input as $row) {
            if (!is_array($row)) {
                continue;
            }

            $question = $this->clean($row['question'] ?? $row['q'] ?? '');
            $answer = $this->clean($row['answer'] ?? $row['a'] ?? '');

            if ($question === '' && $answer === '') {
                continue;
            }

            $faqs[] = ['question' => $question, 'answer' => $answer];
        }

        return $faqs;
    }

    private function toLines($value): array
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map(fn ($item) => $this->clean($item), $value)));
        }

        if (!$value) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $value))));
    }

    private function handleGallery(PackageRequest $request, ?Package $package): array
    {
        $existing = $package ? ($package->gallery_images ?? []) : [];
        $existingMeta = $package ? ($package->gallery_meta ?? []) : [];
        $remove = (array) $request->input('remove_gallery', []);
        $captions = (array) $request->input('gallery_captions', []);

        $gallery = [];
        $meta = [];

        $mediaService = app(MediaLibraryService::class);
        foreach ($existing as $index => $path) {
            if (in_array($path, $remove, true)) {
                $mediaService->safeDeletePublicFile($path);
                continue;
            }
            $gallery[] = $path;
            $meta[] = $this->clean($captions[$path] ?? ($existingMeta[$index] ?? ''));
        }

        foreach ((array) $request->input('gallery_images_selected', []) as $sel) {
            if ($resolved = $mediaService->resolveToPublicPath($sel)) {
                if (!in_array($resolved, $gallery, true)) {
                    $gallery[] = $resolved;
                    $meta[] = '';
                }
            }
        }

        if ($request->hasFile('gallery_images')) {
            $newCaptions = (array) $request->input('new_gallery_captions', []);
            foreach ($request->file('gallery_images') as $i => $image) {
                $path = $image->store('packages/gallery', 'public');
                $gallery[] = $path;
                $meta[] = $this->clean($newCaptions[$i] ?? '');
            }
        }

        return [$gallery, $meta];
    }

    private function syncDestinations(Package $package, PackageRequest $request): void
    {
        $ids = array_filter((array) $request->input('destinations', []));
        $primary = $request->input('primary_destination');

        $sync = [];
        foreach ($ids as $id) {
            $sync[(int) $id] = ['is_primary' => $primary && (string) $id === (string) $primary];
        }
        if ($primary && !isset($sync[(int) $primary])) {
            $sync[(int) $primary] = ['is_primary' => true];
        }

        $package->destinations()->sync($sync);
    }

    private function clean($value): string
    {
        return trim(strip_tags((string) $value));
    }
}

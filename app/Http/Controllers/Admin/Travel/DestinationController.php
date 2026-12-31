<?php

namespace App\Http\Controllers\Admin\Travel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DestinationRequest;
use App\Models\Travel\Destination;
use App\Services\MediaLibraryService;
use Illuminate\Http\Request;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::query()->withCount('packages')->with('parent');

        $search = $request->get('q');
        $classification = $request->get('classification');
        $status = $request->get('status');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        if ($classification) {
            $query->where('classification', $classification);
        }

        if ($status !== null && $status !== '') {
            $query->where('is_active', $status === 'active');
        }

        $isFiltered = $search || $classification || ($status !== null && $status !== '');

        if ($isFiltered) {
            $rows = $query->orderBy('display_order')->orderBy('name')->get()
                ->map(fn ($destination) => ['destination' => $destination, 'depth' => 0]);
        } else {
            $all = $query->orderBy('display_order')->orderBy('name')->get();
            $rows = collect();
            $this->buildTree($all, null, 0, $rows);
        }

        return view('admin.travel.destinations.index', [
            'rows' => $rows,
            'search' => $search,
            'classification' => $classification,
            'status' => $status,
        ]);
    }

    private function buildTree($items, $parentId, int $depth, &$out): void
    {
        foreach ($items as $item) {
            if ($item->parent_id == $parentId) {
                $out->push(['destination' => $item, 'depth' => $depth]);
                $this->buildTree($items, $item->id, $depth + 1, $out);
            }
        }
    }

    public function create()
    {
        return view('admin.travel.destinations.create', [
            'parentOptions' => Destination::treeOptions(),
        ]);
    }

    public function store(DestinationRequest $request)
    {
        $data = $request->validated();
        unset($data['featured_image'], $data['gallery_images'], $data['featured_image_selected'], $data['gallery_images_selected']);

        $mediaService = app(MediaLibraryService::class);
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('destinations', 'public');
        } elseif ($selected = $mediaService->resolveToPublicPath($request->input('featured_image_selected'))) {
            $data['featured_image'] = $selected;
        }

        $gallery = [];
        foreach ((array) $request->input('gallery_images_selected', []) as $sel) {
            if ($resolved = $mediaService->resolveToPublicPath($sel)) {
                $gallery[] = $resolved;
            }
        }
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $gallery[] = $image->store('destinations/gallery', 'public');
            }
        }
        $data['gallery_images'] = $gallery ? array_values(array_unique($gallery)) : null;

        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['display_order'] = (int) ($request->input('display_order') ?? 0);

        Destination::create($data);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination created successfully.');
    }

    public function edit(Destination $destination)
    {
        $exclude = $destination->descendantIds();
        $exclude[] = $destination->id;

        return view('admin.travel.destinations.edit', [
            'destination' => $destination,
            'parentOptions' => Destination::treeOptions($exclude),
        ]);
    }

    public function update(DestinationRequest $request, Destination $destination)
    {
        $exclude = $destination->descendantIds();
        $exclude[] = $destination->id;

        if ($request->filled('parent_id') && in_array((int) $request->input('parent_id'), $exclude, true)) {
            return back()->withInput()
                ->with('error', 'A destination cannot be a child of itself or one of its descendants.');
        }

        $data = $request->validated();
        unset($data['featured_image'], $data['gallery_images'], $data['featured_image_selected'], $data['gallery_images_selected']);

        $mediaService = app(MediaLibraryService::class);
        if ($request->hasFile('featured_image')) {
            $mediaService->safeDeletePublicFile($destination->featured_image);
            $data['featured_image'] = $request->file('featured_image')->store('destinations', 'public');
        } elseif ($selected = $mediaService->resolveToPublicPath($request->input('featured_image_selected'))) {
            $mediaService->safeDeletePublicFile($destination->featured_image);
            $data['featured_image'] = $selected;
        }

        $remove = $request->input('remove_gallery', []);
        $gallery = collect($destination->gallery_images ?? [])
            ->reject(fn ($path) => in_array($path, $remove, true))
            ->values()
            ->all();

        // Safely delete removed non-shared files.
        foreach ($remove as $path) {
            $mediaService->safeDeletePublicFile($path);
        }

        foreach ((array) $request->input('gallery_images_selected', []) as $sel) {
            if ($resolved = $mediaService->resolveToPublicPath($sel)) {
                $gallery[] = $resolved;
            }
        }

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $gallery[] = $image->store('destinations/gallery', 'public');
            }
        }

        $data['gallery_images'] = $gallery ? array_values(array_unique($gallery)) : null;
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['display_order'] = (int) ($request->input('display_order') ?? 0);

        $destination->update($data);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination updated successfully.');
    }

    public function destroy(Destination $destination)
    {
        if ($destination->children()->exists()) {
            return back()->with('error', 'Cannot delete this destination because it has child destinations. Remove or reassign the children first.');
        }

        $packageCount = $destination->packages()->count();
        if ($packageCount > 0) {
            return back()->with('error', "Cannot delete this destination because it is linked to {$packageCount} package(s). Remove the association first.");
        }

        $mediaService = app(MediaLibraryService::class);
        $mediaService->safeDeletePublicFile($destination->featured_image);
        foreach ($destination->gallery_images ?? [] as $image) {
            $mediaService->safeDeletePublicFile($image);
        }

        $destination->delete();

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination deleted successfully.');
    }

    public function toggleActive(Destination $destination)
    {
        $destination->update(['is_active' => !$destination->is_active]);

        return back()->with('success', 'Destination status updated.');
    }
}

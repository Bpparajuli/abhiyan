<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PhotoRequest;
use App\Models\Content\Photo;
use App\Services\MediaLibraryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

class PhotoController extends Controller
{
    public function index(Request $request)
    {
        $query = Photo::with('uploader')->withTrashed();

        if ($request->category) {
            $query->where('category', $request->category);
        }

        $photos = $query->orderBy('created_at', 'desc')->paginate(20);
        $categories = Photo::getCategories();

        return view('admin.content.photos.index', compact('photos', 'categories'));
    }

    public function create()
    {
        $categories = ['Nature', 'Mountains', 'Cities', 'Cultural', 'Wildlife', 'Adventure'];
        return view('admin.content.photos.create', compact('categories'));
    }

    public function store(PhotoRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            // Store original
            $path = $image->store('photos', 'public');

            // Create thumbnail
            $thumbnail = Image::make($image)
                ->resize(300, 200, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode('jpg', 80);

            $thumbnailPath = 'photos/thumbnails/' . basename($path);
            Storage::disk('public')->put($thumbnailPath, $thumbnail);

            $data['image_path'] = $path;
            $data['thumbnail_path'] = $thumbnailPath;
        } elseif ($selected = app(MediaLibraryService::class)->resolveToPublicPath($request->input('image_selected'))) {
            $thumbCandidate = 'media/thumbs/' . basename($selected);
            $data['image_path'] = $selected;
            $data['thumbnail_path'] = Storage::disk('public')->exists($thumbCandidate) ? $thumbCandidate : $selected;
        }
        unset($data['image'], $data['image_selected']);

        $data['uploaded_by'] = auth()->id();
        $data['is_featured'] = $request->has('is_featured');
        $data['is_active'] = $request->has('is_active');

        Photo::create($data);

        return redirect()->route('admin.photos.index')
            ->with('success', 'Photo uploaded successfully.');
    }

    public function edit(Photo $photo)
    {
        $categories = ['Nature', 'Mountains', 'Cities', 'Cultural', 'Wildlife', 'Adventure'];
        return view('admin.content.photos.edit', compact('photo', 'categories'));
    }

    public function update(PhotoRequest $request, Photo $photo)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            app(MediaLibraryService::class)->safeDeletePublicFile($photo->image_path);
            app(MediaLibraryService::class)->safeDeletePublicFile($photo->thumbnail_path);

            $image = $request->file('image');
            $path = $image->store('photos', 'public');

            $thumbnail = Image::make($image)
                ->resize(300, 200, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                })
                ->encode('jpg', 80);

            $thumbnailPath = 'photos/thumbnails/' . basename($path);
            Storage::disk('public')->put($thumbnailPath, $thumbnail);

            $data['image_path'] = $path;
            $data['thumbnail_path'] = $thumbnailPath;
        } elseif ($selected = app(MediaLibraryService::class)->resolveToPublicPath($request->input('image_selected'))) {
            app(MediaLibraryService::class)->safeDeletePublicFile($photo->image_path);
            app(MediaLibraryService::class)->safeDeletePublicFile($photo->thumbnail_path);
            $thumbCandidate = 'media/thumbs/' . basename($selected);
            $data['image_path'] = $selected;
            $data['thumbnail_path'] = Storage::disk('public')->exists($thumbCandidate) ? $thumbCandidate : $selected;
        }
        unset($data['image'], $data['image_selected']);

        $data['is_featured'] = $request->has('is_featured');
        $data['is_active'] = $request->has('is_active');

        $photo->update($data);

        return redirect()->route('admin.photos.index')
            ->with('success', 'Photo updated successfully.');
    }

    public function destroy(Photo $photo)
    {
        $photo->delete();
        return redirect()->route('admin.photos.index')
            ->with('success', 'Photo moved to trash.');
    }

    public function restore($id)
    {
        $photo = Photo::withTrashed()->findOrFail($id);
        $photo->restore();
        return redirect()->route('admin.photos.index')
            ->with('success', 'Photo restored successfully.');
    }

    public function forceDelete($id)
    {
        $photo = Photo::withTrashed()->findOrFail($id);

        app(MediaLibraryService::class)->safeDeletePublicFile($photo->image_path);
        app(MediaLibraryService::class)->safeDeletePublicFile($photo->thumbnail_path);

        $photo->forceDelete();

        return redirect()->route('admin.photos.index')
            ->with('success', 'Photo permanently deleted.');
    }
}

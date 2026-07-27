<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PhotoRequest;
use App\Models\Content\Photo;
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
        }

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
            // Delete old images
            if ($photo->image_path) {
                Storage::disk('public')->delete($photo->image_path);
            }
            if ($photo->thumbnail_path) {
                Storage::disk('public')->delete($photo->thumbnail_path);
            }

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
        }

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

        if ($photo->image_path) {
            Storage::disk('public')->delete($photo->image_path);
        }
        if ($photo->thumbnail_path) {
            Storage::disk('public')->delete($photo->thumbnail_path);
        }

        $photo->forceDelete();

        return redirect()->route('admin.photos.index')
            ->with('success', 'Photo permanently deleted.');
    }
}

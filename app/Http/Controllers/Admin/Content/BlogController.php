<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BlogPostRequest;
use App\Models\Content\BlogPost;
use App\Services\MediaLibraryService;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = BlogPost::with('author')->withTrashed();

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->category) {
            $query->where('category', $request->category);
        }

        $posts = $query->orderBy('created_at', 'desc')->paginate(15);
        $categories = BlogPost::distinct()->pluck('category')->filter();

        return view('admin.content.blog.index', compact('posts', 'categories'));
    }

    public function create()
    {
        $categories = ['Travel Tips', 'Destination Guide', 'Trekking', 'Culture', 'News', 'Offers'];
        return view('admin.content.blog.create', compact('categories'));
    }

    public function store(BlogPostRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('blog', 'public');
        } elseif ($selected = app(MediaLibraryService::class)->resolveToPublicPath($request->input('featured_image_selected'))) {
            $data['featured_image'] = $selected;
        }
        unset($data['featured_image_selected']);

        $data['author_id'] = auth()->id();
        $data['tags'] = $request->tags ?? [];

        if ($request->status == 'published') {
            $data['published_at'] = now();
        }

        BlogPost::create($data);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post created successfully.');
    }

    public function edit(BlogPost $blog)
    {
        $categories = ['Travel Tips', 'Destination Guide', 'Trekking', 'Culture', 'News', 'Offers'];
        return view('admin.content.blog.edit', compact('blog', 'categories'));
    }

    public function update(BlogPostRequest $request, BlogPost $blog)
    {
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            app(MediaLibraryService::class)->safeDeletePublicFile($blog->featured_image);
            $data['featured_image'] = $request->file('featured_image')->store('blog', 'public');
        } elseif ($selected = app(MediaLibraryService::class)->resolveToPublicPath($request->input('featured_image_selected'))) {
            app(MediaLibraryService::class)->safeDeletePublicFile($blog->featured_image);
            $data['featured_image'] = $selected;
        }
        unset($data['featured_image_selected']);

        $data['tags'] = $request->tags ?? [];

        if ($request->status == 'published' && $blog->status != 'published') {
            $data['published_at'] = now();
        }

        $blog->update($data);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post updated successfully.');
    }

    public function destroy(BlogPost $blog)
    {
        $blog->delete();
        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post moved to trash.');
    }

    public function restore($id)
    {
        $post = BlogPost::withTrashed()->findOrFail($id);
        $post->restore();
        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post restored successfully.');
    }

    public function forceDelete($id)
    {
        $post = BlogPost::withTrashed()->findOrFail($id);
        app(MediaLibraryService::class)->safeDeletePublicFile($post->featured_image);
        $post->forceDelete();
        return redirect()->route('admin.blog.index')
            ->with('success', 'Blog post permanently deleted.');
    }
}

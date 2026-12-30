<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Content\BlogPost;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::published();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $term = trim((string) $request->search);
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhere('excerpt', 'like', "%{$term}%")
                    ->orWhere('content', 'like', "%{$term}%");
            });
        }

        match ($request->input('sort')) {
            'popular' => $query->orderBy('views', 'desc'),
            'oldest' => $query->orderBy('published_at', 'asc'),
            default => $query->orderBy('published_at', 'desc'),
        };

        $posts = $query->paginate(12)->withQueryString();
        $featuredPosts = BlogPost::published()->orderBy('views', 'desc')->orderBy('published_at', 'desc')->limit(6)->get();
        $categories = BlogPost::published()->whereNotNull('category')->where('category', '!=', '')->distinct()->orderBy('category')->pluck('category');
        $recentPosts = BlogPost::published()->latest('published_at')->limit(5)->get();

        return view('frontend.blog.index', compact('posts', 'featuredPosts', 'categories', 'recentPosts'));
    }

    public function show($slug)
    {
        $post = BlogPost::where('slug', $slug)->published()->firstOrFail();
        $post->increment('views');

        $relatedPosts = BlogPost::published()
            ->where('category', $post->category)
            ->where('id', '!=', $post->id)
            ->limit(6)
            ->get();

        if ($relatedPosts->isEmpty()) {
            $relatedPosts = BlogPost::published()->where('id', '!=', $post->id)->latest('published_at')->limit(6)->get();
        }

        return view('frontend.blog.show', compact('post', 'relatedPosts'));
    }
}

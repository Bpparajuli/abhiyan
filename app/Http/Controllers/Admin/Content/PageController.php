<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Content\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::with('creator')->withTrashed()->get();
        return view('admin.content.pages.index', compact('pages'));
    }

    public function create()
    {
        $templates = ['default', 'full_width', 'landing'];
        $sectionTypes = ['hero', 'text', 'image', 'gallery', 'cta', 'contact', 'features', 'testimonials'];

        return view('admin.content.pages.create', compact('templates', 'sectionTypes'));
    }

    public function store(PageRequest $request)
    {
        $data = $request->validated();

        // Decode sections from JSON
        $data['sections'] = json_decode($request->sections, true) ?? [];
        $data['is_active'] = $request->has('is_active');
        $data['created_by'] = auth()->id();

        Page::create($data);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page created successfully.');
    }

    public function edit(Page $page)
    {
        $templates = ['default', 'full_width', 'landing'];
        $sectionTypes = ['hero', 'text', 'image', 'gallery', 'cta', 'contact', 'features', 'testimonials'];

        return view('admin.content.pages.edit', compact('page', 'templates', 'sectionTypes'));
    }

    public function update(PageRequest $request, Page $page)
    {
        $data = $request->validated();

        // Decode sections from JSON
        $data['sections'] = json_decode($request->sections, true) ?? [];
        $data['is_active'] = $request->has('is_active');
        $data['updated_by'] = auth()->id();

        $page->update($data);

        return redirect()->route('admin.pages.index')
            ->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.pages.index')
            ->with('success', 'Page moved to trash.');
    }

    public function restore($id)
    {
        $page = Page::withTrashed()->findOrFail($id);
        $page->restore();
        return redirect()->route('admin.pages.index')
            ->with('success', 'Page restored successfully.');
    }

    public function forceDelete($id)
    {
        $page = Page::withTrashed()->findOrFail($id);
        $page->forceDelete();
        return redirect()->route('admin.pages.index')
            ->with('success', 'Page permanently deleted.');
    }

    public function preview($id)
    {
        $page = Page::findOrFail($id);
        return view('frontend.pages.show', compact('page'));
    }
}

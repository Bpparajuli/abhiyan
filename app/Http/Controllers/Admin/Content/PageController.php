<?php

namespace App\Http\Controllers\Admin\Content;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Cms\ContentRevision;
use App\Models\Content\Page;

class PageController extends Controller
{
    public function index()
    {
        return redirect()->route('admin.content.site.index', ['group' => 'dynamic-pages']);
    }

    public function create()
    {
        $templates = ['default', 'full_width', 'landing'];
        $sectionTypes = ['hero', 'text', 'image', 'gallery', 'cta', 'contact', 'features', 'testimonials', 'packages'];
        $linkOptions = SiteContentController::buildLinkOptions();

        return view('admin.content.pages.create', compact('templates', 'sectionTypes', 'linkOptions'));
    }

    public function store(PageRequest $request)
    {
        $data = $request->validated();
        $data['sections'] = json_decode((string) $request->sections, true) ?? [];
        $data['is_active'] = $request->has('is_active');
        $data['created_by'] = auth()->id();

        $page = Page::create($data);

        return redirect()
            ->route('admin.content.site.index', ['group' => 'dynamic-pages', 'page' => $page->id])
            ->with('success', 'Page created successfully.');
    }

    public function edit(Page $page)
    {
        $templates = ['default', 'full_width', 'landing'];
        $sectionTypes = ['hero', 'text', 'image', 'gallery', 'cta', 'contact', 'features', 'testimonials', 'packages'];
        $linkOptions = SiteContentController::buildLinkOptions();
        $editingPageRevisions = ContentRevision::where('revisionable_type', $page->getMorphClass())
            ->where('revisionable_id', $page->id)
            ->with('editor')
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.content.pages.edit', compact('page', 'templates', 'sectionTypes', 'linkOptions', 'editingPageRevisions'));
    }

    public function update(PageRequest $request, Page $page)
    {
        ContentRevision::capture($page, 'Before update by ' . (auth()->user()?->name ?? 'admin'));

        $data = $request->validated();
        $data['sections'] = json_decode((string) $request->sections, true) ?? [];
        $data['is_active'] = $request->has('is_active');
        $data['updated_by'] = auth()->id();

        $page->update($data);

        return redirect()
            ->route('admin.content.site.index', ['group' => 'dynamic-pages', 'page' => $page->id])
            ->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page)
    {
        $page->delete();

        return redirect()->route('admin.content.site.index', ['group' => 'dynamic-pages'])
            ->with('success', 'Page moved to trash.');
    }

    public function restore($id)
    {
        $page = Page::withTrashed()->findOrFail($id);
        $page->restore();

        return redirect()->route('admin.content.site.index', ['group' => 'dynamic-pages'])
            ->with('success', 'Page restored successfully.');
    }

    public function forceDelete($id)
    {
        $page = Page::withTrashed()->findOrFail($id);
        $page->forceDelete();

        return redirect()->route('admin.content.site.index', ['group' => 'dynamic-pages'])
            ->with('success', 'Page permanently deleted.');
    }

    public function preview($id)
    {
        $page = Page::findOrFail($id);

        return view('frontend.pages.show', compact('page'));
    }
}

<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\ContentRevision;
use App\Models\Cms\UrlRedirect;
use App\Models\Media;
use App\Models\Travel\Destination;
use App\Models\Travel\Package;

class SeoController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $audit = [
            'packages_missing_meta' => Package::active()->where(fn ($q) => $q->whereNull('meta_description')->orWhere('meta_description', ''))->count(),
            'destinations_missing_meta' => Destination::active()->where(fn ($q) => $q->whereNull('seo_description')->orWhere('seo_description', ''))->count(),
            'images_missing_alt' => Media::where(fn ($q) => $q->whereNull('alt')->orWhere('alt', ''))->count(),
            'active_redirects' => UrlRedirect::where('is_active', true)->count(),
            'content_revisions' => ContentRevision::count(),
        ];

        $recentRevisions = ContentRevision::with('editor')->latest()->limit(15)->get();

        return view('admin.cms.seo.index', compact('audit', 'recentRevisions'));
    }

    public function restoreRevision(ContentRevision $revision)
    {
        $model = $revision->revisionable;
        if (!$model) {
            return back()->with('error', 'The original record no longer exists.');
        }

        $fillable = $model->getFillable();
        $restoreData = collect($revision->snapshot ?? [])
            ->only($fillable)
            ->all();

        $model->fill($restoreData);
        $model->save();

        return back()->with('success', 'Revision restored successfully.');
    }
}

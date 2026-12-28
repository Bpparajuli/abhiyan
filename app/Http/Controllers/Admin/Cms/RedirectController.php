<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\UrlRedirect;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $redirects = UrlRedirect::orderByDesc('created_at')->paginate(30);

        return view('admin.cms.redirects.index', compact('redirects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'source_path' => 'required|string|max:255',
            'target_path' => 'required|string|max:255',
            'status_code' => 'required|in:301,302',
            'notes' => 'nullable|string|max:255',
        ]);

        $source = UrlRedirect::normalizePath($validated['source_path']);
        $target = trim($validated['target_path']);

        if (!preg_match('#^(https?://|/)#i', $target)) {
            return back()->withErrors(['target_path' => 'Target path must start with / or http(s)://']);
        }

        UrlRedirect::updateOrCreate(
            ['source_path' => $source],
            [
                'target_path' => $target,
                'status_code' => (int) $validated['status_code'],
                'notes' => $validated['notes'] ?? null,
                'is_active' => true,
            ]
        );

        return back()->with('success', "Redirect {$source} → {$target} saved.");
    }

    public function destroy(UrlRedirect $redirect)
    {
        $redirect->delete();

        return back()->with('success', 'Redirect deleted.');
    }
}

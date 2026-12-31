<?php

namespace App\Http\Controllers\Admin\Travel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TransportRequest;
use App\Models\Travel\Transport;
use App\Services\MediaLibraryService;

class TransportController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $transports = Transport::with('creator')
            ->withTrashed()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.travel.transports.index', compact('transports'));
    }

    public function create()
    {
        return view('admin.travel.transports.create');
    }

    public function store(TransportRequest $request)
    {
        $data = $request->validated();

        $data['departure_times'] = $request->departure_times ?? [];
        $data['amenities'] = $request->amenities ?? [];
        $data['created_by'] = auth()->id();
        $data['is_active'] = $request->has('is_active');
        $data['is_featured'] = $request->has('is_featured');

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('transports', 'public');
        } elseif ($selected = app(MediaLibraryService::class)->resolveToPublicPath($request->input('featured_image_selected'))) {
            $data['featured_image'] = $selected;
        }
        unset($data['featured_image_selected']);

        Transport::create($data);

        return redirect()->route('admin.transports.index')
            ->with('success', 'Transport created successfully.');
    }

    public function edit(Transport $transport)
    {
        return view('admin.travel.transports.edit', compact('transport'));
    }

    public function update(TransportRequest $request, Transport $transport)
    {
        $data = $request->validated();

        $data['departure_times'] = $request->departure_times ?? [];
        $data['amenities'] = $request->amenities ?? [];
        $data['updated_by'] = auth()->id();
        $data['is_active'] = $request->has('is_active');
        $data['is_featured'] = $request->has('is_featured');

        if ($request->hasFile('featured_image')) {
            app(MediaLibraryService::class)->safeDeletePublicFile($transport->featured_image);
            $data['featured_image'] = $request->file('featured_image')->store('transports', 'public');
        } elseif ($selected = app(MediaLibraryService::class)->resolveToPublicPath($request->input('featured_image_selected'))) {
            app(MediaLibraryService::class)->safeDeletePublicFile($transport->featured_image);
            $data['featured_image'] = $selected;
        }
        unset($data['featured_image_selected']);

        $transport->update($data);

        return redirect()->route('admin.transports.index')
            ->with('success', 'Transport updated successfully.');
    }

    public function destroy(Transport $transport)
    {
        $transport->delete();
        return redirect()->route('admin.transports.index')
            ->with('success', 'Transport moved to trash.');
    }

    public function restore($id)
    {
        $transport = Transport::withTrashed()->findOrFail($id);
        $transport->restore();
        return redirect()->route('admin.transports.index')
            ->with('success', 'Transport restored successfully.');
    }

    public function forceDelete($id)
    {
        $transport = Transport::withTrashed()->findOrFail($id);
        $transport->forceDelete();
        return redirect()->route('admin.transports.index')
            ->with('success', 'Transport permanently deleted.');
    }
}

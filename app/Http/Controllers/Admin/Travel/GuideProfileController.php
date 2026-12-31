<?php

namespace App\Http\Controllers\Admin\Travel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GuideProfileRequest;
use App\Models\Travel\GuideProfile;
use App\Services\MediaLibraryService;
use Illuminate\Http\Request;

class GuideProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = GuideProfile::with('creator')->withTrashed();

        if ($request->language) {
            $query->byLanguage($request->language);
        }

        if ($request->specialization) {
            $query->bySpecialization($request->specialization);
        }

        $guides = $query->orderBy('created_at', 'desc')->paginate(15);

        $allLanguages = ['English', 'Spanish', 'French', 'German', 'Italian', 'Chinese', 'Japanese', 'Arabic', 'Russian', 'Hindi', 'Nepali'];
        $allSpecializations = ['Trekking', 'City Tours', 'Wildlife', 'Cultural', 'Adventure', 'Hiking', 'Mountaineering', 'Photography', 'Food Tours', 'Historical'];

        return view('admin.travel.guides.index', compact('guides', 'allLanguages', 'allSpecializations'));
    }

    public function create()
    {
        $allLanguages = ['English', 'Spanish', 'French', 'German', 'Italian', 'Chinese', 'Japanese', 'Arabic', 'Russian', 'Hindi', 'Nepali'];
        $allSpecializations = ['Trekking', 'City Tours', 'Wildlife', 'Cultural', 'Adventure', 'Hiking', 'Mountaineering', 'Photography', 'Food Tours', 'Historical'];

        return view('admin.travel.guides.create', compact('allLanguages', 'allSpecializations'));
    }

    public function store(GuideProfileRequest $request)
    {
        $data = $request->validated();

        $mediaService = app(MediaLibraryService::class);
        if ($request->hasFile('profile_image')) {
            $data['profile_image'] = $request->file('profile_image')
                ->store('guides', 'public');
        } elseif ($selected = $mediaService->resolveToPublicPath($request->input('profile_image_selected'))) {
            $data['profile_image'] = $selected;
        }
        unset($data['profile_image_selected'], $data['portfolio_images_selected']);

        $portfolio = [];
        foreach ((array) $request->input('portfolio_images_selected', []) as $sel) {
            if ($resolved = $mediaService->resolveToPublicPath($sel)) {
                $portfolio[] = $resolved;
            }
        }
        if ($request->hasFile('portfolio_images')) {
            foreach ($request->file('portfolio_images') as $image) {
                $portfolio[] = $image->store('guides/portfolio', 'public');
            }
        }
        if (!empty($portfolio)) {
            $data['portfolio_images'] = array_values(array_unique($portfolio));
        }

        $data['languages'] = $request->languages ?? [];
        $data['specializations'] = $request->specializations ?? [];
        $data['created_by'] = auth()->id();
        $data['is_active'] = $request->has('is_active');
        $data['is_featured'] = $request->has('is_featured');

        GuideProfile::create($data);

        return redirect()->route('admin.guides.index')
            ->with('success', 'Guide profile created successfully.');
    }

    public function edit(GuideProfile $guide)
    {
        $allLanguages = ['English', 'Spanish', 'French', 'German', 'Italian', 'Chinese', 'Japanese', 'Arabic', 'Russian', 'Hindi', 'Nepali'];
        $allSpecializations = ['Trekking', 'City Tours', 'Wildlife', 'Cultural', 'Adventure', 'Hiking', 'Mountaineering', 'Photography', 'Food Tours', 'Historical'];

        return view('admin.travel.guides.edit', compact('guide', 'allLanguages', 'allSpecializations'));
    }

    public function update(GuideProfileRequest $request, GuideProfile $guide)
    {
        $data = $request->validated();

        $mediaService = app(MediaLibraryService::class);
        if ($request->hasFile('profile_image')) {
            $mediaService->safeDeletePublicFile($guide->profile_image);
            $data['profile_image'] = $request->file('profile_image')
                ->store('guides', 'public');
        } elseif ($selected = $mediaService->resolveToPublicPath($request->input('profile_image_selected'))) {
            $mediaService->safeDeletePublicFile($guide->profile_image);
            $data['profile_image'] = $selected;
        }
        unset($data['profile_image_selected'], $data['portfolio_images_selected']);

        $selectedPortfolio = array_values(array_filter(array_map(
            fn ($sel) => $mediaService->resolveToPublicPath($sel),
            (array) $request->input('portfolio_images_selected', [])
        )));
        if ($request->hasFile('portfolio_images') || !empty($selectedPortfolio)) {
            $portfolio = $guide->portfolio_images ?? [];
            foreach ($selectedPortfolio as $p) {
                $portfolio[] = $p;
            }
            if ($request->hasFile('portfolio_images')) {
                foreach ($request->file('portfolio_images') as $image) {
                    $portfolio[] = $image->store('guides/portfolio', 'public');
                }
            }
            $data['portfolio_images'] = array_values(array_unique($portfolio));
        }

        $data['languages'] = $request->languages ?? [];
        $data['specializations'] = $request->specializations ?? [];
        $data['updated_by'] = auth()->id();
        $data['is_active'] = $request->has('is_active');
        $data['is_featured'] = $request->has('is_featured');

        $guide->update($data);

        return redirect()->route('admin.guides.index')
            ->with('success', 'Guide profile updated successfully.');
    }

    public function destroy(GuideProfile $guide)
    {
        $guide->delete();
        return redirect()->route('admin.guides.index')
            ->with('success', 'Guide moved to trash.');
    }

    public function restore($id)
    {
        $guide = GuideProfile::withTrashed()->findOrFail($id);
        $guide->restore();
        return redirect()->route('admin.guides.index')
            ->with('success', 'Guide restored successfully.');
    }

    public function forceDelete($id)
    {
        $guide = GuideProfile::withTrashed()->findOrFail($id);

        $mediaService = app(MediaLibraryService::class);
        $mediaService->safeDeletePublicFile($guide->profile_image);
        foreach ($guide->portfolio_images ?? [] as $image) {
            $mediaService->safeDeletePublicFile($image);
        }

        $guide->forceDelete();
        return redirect()->route('admin.guides.index')
            ->with('success', 'Guide permanently deleted.');
    }
}

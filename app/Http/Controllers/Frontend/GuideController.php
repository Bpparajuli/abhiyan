<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Travel\GuideProfile;
use Illuminate\Http\Request;

class GuideController extends Controller
{
    public function index(Request $request)
    {
        $query = GuideProfile::active();

        if ($request->language) {
            $query->byLanguage($request->language);
        }

        if ($request->specialization) {
            $query->bySpecialization($request->specialization);
        }

        $guides = $query->latest()->paginate(12);

        $languages = ['English', 'Spanish', 'French', 'German', 'Italian', 'Chinese', 'Japanese', 'Arabic', 'Russian', 'Hindi', 'Nepali'];
        $specializations = ['Trekking', 'City Tours', 'Wildlife', 'Cultural', 'Adventure', 'Hiking', 'Mountaineering', 'Photography', 'Food Tours', 'Historical'];

        return view('frontend.guides.index', compact('guides', 'languages', 'specializations'));
    }

    public function show($slug)
    {
        $guide = GuideProfile::where('slug', $slug)->active()->firstOrFail();

        $relatedGuides = GuideProfile::active()
            ->where('id', '!=', $guide->id)
            ->where(function ($q) use ($guide) {
                $q->whereJsonContains('specializations', $guide->specializations[0] ?? '')
                    ->orWhereJsonContains('languages', $guide->languages[0] ?? '');
            })
            ->limit(3)
            ->get();

        return view('frontend.guides.show', compact('guide', 'relatedGuides'));
    }
}

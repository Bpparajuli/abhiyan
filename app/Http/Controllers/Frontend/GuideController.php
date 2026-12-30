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

        if ($request->filled('q')) {
            $term = trim((string) $request->input('q'));
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('bio', 'like', "%{$term}%");
            });
        }

        if ($request->filled('language')) {
            $query->byLanguage($request->language);
        }

        if ($request->filled('specialization')) {
            $query->bySpecialization($request->specialization);
        }

        match ($request->input('sort')) {
            'rate_asc' => $query->orderBy('daily_rate', 'asc'),
            'rate_desc' => $query->orderBy('daily_rate', 'desc'),
            'experience_desc' => $query->orderBy('years_experience', 'desc'),
            default => $query->orderBy('is_featured', 'desc')->latest(),
        };

        $guides = $query->paginate(12)->withQueryString();
        $featuredGuides = GuideProfile::active()->featured()->limit(12)->get()->sortByDesc('average_rating')->take(8)->values();
        if ($featuredGuides->isEmpty()) {
            $featuredGuides = GuideProfile::active()->orderBy('years_experience', 'desc')->limit(6)->get();
        }

        $languages = ['English', 'Spanish', 'French', 'German', 'Italian', 'Chinese', 'Japanese', 'Arabic', 'Russian', 'Hindi', 'Nepali'];
        $specializations = ['Trekking', 'City Tours', 'Wildlife', 'Cultural', 'Adventure', 'Hiking', 'Mountaineering', 'Photography', 'Food Tours', 'Historical'];

        return view('frontend.guides.index', compact('guides', 'featuredGuides', 'languages', 'specializations'));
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
            ->limit(6)
            ->get();

        if ($relatedGuides->isEmpty()) {
            $relatedGuides = GuideProfile::active()->where('id', '!=', $guide->id)->latest()->limit(6)->get();
        }

        return view('frontend.guides.show', compact('guide', 'relatedGuides'));
    }
}

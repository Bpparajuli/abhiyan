<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Content\BlogPost;
use App\Models\Content\Photo;
use App\Models\Content\Testimonial;
use App\Models\SiteContent;
use App\Models\Travel\Destination;
use App\Models\Travel\GuideProfile;
use App\Models\Travel\Hotel;
use App\Models\Travel\Package;
use App\Models\Travel\Rental;
use App\Models\Travel\Transport;
use App\Services\MenuService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    protected MenuService $menuService;

    public function __construct(MenuService $menuService)
    {
        $this->menuService = $menuService;
    }

    public function index(Request $request)
    {
        $isAdminPreview = $request->boolean('cms_preview')
            && auth()->check()
            && auth()->user()->isAdmin();

        if ($isAdminPreview) {
            SiteContent::enablePreview(true);
            app()->terminating(fn () => SiteContent::enablePreview(false));
        } else {
            SiteContent::enablePreview(false);
        }

        $headerMenu = $this->menuService->getMenu('header');

        $featuredPackages = Package::active()->featured()->limit(3)->get();
        $packages = Package::active()->limit(6)->get();
        $featuredHotels = Hotel::active()->featured()->limit(3)->get();
        $hotels = Hotel::active()->limit(6)->get();
        $featuredTransports = Transport::active()->featured()->limit(6)->get();
        $transports = Transport::active()->limit(6)->get();
        $featuredRentals = Rental::available()->featured()->limit(4)->get();
        $rentals = Rental::available()->limit(4)->get();
        $guides = GuideProfile::active()->featured()->limit(6)->get();
        $featuredPhotos = Photo::active()->featured()->limit(8)->get();
        $testimonials = Testimonial::approved()->featured()->limit(6)->get();
        $recentBlogs = BlogPost::published()->limit(4)->get();

        $internationalIds = Destination::active()->international()->pluck('id');
        $outboundDestinations = $internationalIds->isNotEmpty()
            ? Package::active()->whereHas('destinations', fn ($q) => $q->whereIn('destinations.id', $internationalIds))->limit(5)->get()
            : Package::active()->where('destination', '!=', 'Nepal')->limit(5)->get();

        // Store ONLY plain arrays/scalars in cache so Laravel 13's
        // `serializable_classes => false` never produces __PHP_Incomplete_Class.
        $buildCachedArrays = function () use ($packages): array {
            $homeDestinations = Destination::treeOptions();
            $homeCategories = Package::active()
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->orderBy('category')
                ->pluck('category')
                ->values()
                ->all();

            $carouselDestinations = Destination::active()
                ->orderBy('display_order')
                ->orderBy('name')
                ->limit(8)
                ->get()
                ->map(fn ($destination) => [
                    'name' => (string) $destination->name,
                    'img' => (string) $destination->featured_image_url,
                    'desc' => (string) ($destination->short_description
                        ? Str::limit($destination->short_description, 60)
                        : ucfirst($destination->type ?? 'Destination')),
                    'url' => route('destinations.show', $destination->slug),
                ])
                ->values()
                ->all();

            if (empty($carouselDestinations)) {
                $carouselDestinations = collect($packages)->take(5)->map(fn ($package) => [
                    'name' => (string) $package->name,
                    'img' => (string) $package->featured_image_url,
                    'desc' => (string) Str::limit($package->short_description, 60),
                    'url' => route('packages.show', $package->slug),
                ])->values()->all();
            }

            return [
                'v' => 2,
                'homeDestinations' => $homeDestinations,
                'homeCategories' => $homeCategories,
                'carouselDestinations' => $carouselDestinations,
            ];
        };

        if ($isAdminPreview) {
            $cached = $buildCachedArrays();
        } else {
            try {
                $cached = Cache::get('frontend_home_catalog');
            } catch (\Throwable $e) {
                $cached = null;
            }

            // Self-heal missing or legacy serialized-object cache entries.
            if (!is_array($cached) || ($cached['v'] ?? null) !== 2) {
                $cached = $buildCachedArrays();
                Cache::put('frontend_home_catalog', $cached, 300);
            }
        }

        $homeDestinations = (array) ($cached['homeDestinations'] ?? []);
        $homeCategories = collect((array) ($cached['homeCategories'] ?? []));
        $carouselDestinations = (array) ($cached['carouselDestinations'] ?? []);

        // Compute counters dynamically from SiteContent so draft/published changes appear immediately.
        $counterTravelers = (int) content('home.stats.travelers', 10000);
        $counterDestinations = max(Destination::active()->count(), (int) content('home.stats.destinations', 120));

        return view('frontend.home.index', compact(
            'featuredPackages',
            'packages',
            'featuredHotels',
            'hotels',
            'featuredTransports',
            'transports',
            'featuredRentals',
            'rentals',
            'guides',
            'featuredPhotos',
            'testimonials',
            'recentBlogs',
            'outboundDestinations',
            'homeDestinations',
            'homeCategories',
            'carouselDestinations',
            'headerMenu',
            'counterTravelers',
            'counterDestinations',
            'isAdminPreview'
        ));
    }
}

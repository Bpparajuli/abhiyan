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

        $loadCatalog = function () {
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

            $homeDestinations = Destination::treeOptions();
            $homeCategories = Package::active()
                ->whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->orderBy('category')
                ->pluck('category');

            $carouselDestinations = Destination::active()
                ->orderBy('display_order')
                ->orderBy('name')
                ->limit(8)
                ->get()
                ->map(fn ($destination) => [
                    'name' => $destination->name,
                    'img' => $destination->featured_image_url,
                    'desc' => $destination->short_description
                        ? Str::limit($destination->short_description, 60)
                        : ucfirst($destination->type ?? 'Destination'),
                    'url' => route('destinations.show', $destination->slug),
                ])
                ->values()
                ->all();

            if (empty($carouselDestinations)) {
                $carouselDestinations = collect($packages)->take(5)->map(fn ($package) => [
                    'name' => $package->name,
                    'img' => $package->featured_image_url,
                    'desc' => Str::limit($package->short_description, 60),
                    'url' => route('packages.show', $package->slug),
                ])->values()->all();
            }

            return compact(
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
                'carouselDestinations'
            );
        };

        $data = $isAdminPreview
            ? $loadCatalog()
            : Cache::remember('frontend_home_catalog', 300, $loadCatalog);

        // Compute counters dynamically from SiteContent so draft/published changes appear immediately.
        $counterTravelers = (int) content('home.stats.travelers', 10000);
        $counterDestinations = max(Destination::active()->count(), (int) content('home.stats.destinations', 120));

        return view('frontend.home.index', array_merge(
            $data,
            compact('headerMenu', 'counterTravelers', 'counterDestinations', 'isAdminPreview')
        ));
    }
}

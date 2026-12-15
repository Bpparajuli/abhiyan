<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Travel\Package;
use App\Models\Travel\Hotel;
use App\Models\Travel\Transport;
use App\Models\Travel\Rental;
use App\Models\Travel\GuideProfile;
use App\Models\Travel\Destination;
use App\Models\Content\Testimonial;
use App\Models\Content\BlogPost;
use App\Models\Content\Photo;
use App\Services\MenuService;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    protected $menuService;

    public function __construct(MenuService $menuService)
    {
        $this->menuService = $menuService;
    }

    public function index()
    {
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
        $outboundDestinations = Package::active()->where('destination', '!=', 'Nepal')->limit(5)->get();
        $counterTravelers = 10000;
        $counterDestinations = 120;

        // Load header menu
        $headerMenu = $this->menuService->getMenu('header');

        // Dynamic homepage filters and carousel (database-driven).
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
            'counterTravelers',
            'counterDestinations',
            'headerMenu',
            'homeDestinations',
            'homeCategories',
            'carouselDestinations'
        ));
    }
}

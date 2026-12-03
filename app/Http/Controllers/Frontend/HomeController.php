<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Travel\Package;
use App\Models\Travel\Hotel;
use App\Models\Travel\Transport;
use App\Models\Travel\Rental;
use App\Models\Travel\GuideProfile;
use App\Models\Content\Testimonial;
use App\Models\Content\BlogPost;
use App\Models\Content\Photo;
use App\Services\MenuService;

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
            'headerMenu'
        ));
    }
}

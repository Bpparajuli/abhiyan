<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Travel\Package;
use App\Models\Travel\Hotel;
use App\Models\Content\Testimonial;
use App\Models\Content\BlogPost;

class HomeController extends Controller
{
    public function index()
    {
        $featuredPackages = Package::active()->featured()->limit(6)->get();
        $featuredHotels = Hotel::active()->featured()->limit(4)->get();
        $testimonials = Testimonial::approved()->featured()->limit(6)->get();
        $recentBlogs = BlogPost::published()->limit(3)->get();

        return view('frontend.home.index', compact(
            'featuredPackages',
            'featuredHotels',
            'testimonials',
            'recentBlogs'
        ));
    }
}

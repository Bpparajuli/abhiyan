<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Content\BlogPost;
use App\Models\Content\Page;
use App\Models\Travel\Destination;
use App\Models\Travel\GuideProfile;
use App\Models\Travel\Hotel;
use App\Models\Travel\Package;

class SitemapController extends Controller
{
    public function xml()
    {
        $urls = collect([
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => route('packages.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => route('destinations.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('hotels.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('guides.index'), 'priority' => '0.7', 'changefreq' => 'weekly'],
            ['loc' => route('blog.index'), 'priority' => '0.8', 'changefreq' => 'daily'],
            ['loc' => route('faqs.index'), 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['loc' => route('calculator.index'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('contact.index'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ]);

        Destination::active()->get(['slug', 'updated_at'])->each(fn ($d) => $urls->push([
            'loc' => route('destinations.show', $d->slug),
            'lastmod' => optional($d->updated_at)->toAtomString(),
            'priority' => '0.8',
            'changefreq' => 'weekly',
        ]));

        Package::active()->get(['slug', 'updated_at'])->each(fn ($p) => $urls->push([
            'loc' => route('packages.show', $p->slug),
            'lastmod' => optional($p->updated_at)->toAtomString(),
            'priority' => '0.9',
            'changefreq' => 'weekly',
        ]));

        Hotel::active()->get(['slug', 'updated_at'])->each(fn ($h) => $urls->push([
            'loc' => route('hotels.show', $h->slug),
            'lastmod' => optional($h->updated_at)->toAtomString(),
            'priority' => '0.7',
            'changefreq' => 'weekly',
        ]));

        GuideProfile::active()->get(['slug', 'updated_at'])->each(fn ($g) => $urls->push([
            'loc' => route('guides.show', $g->slug),
            'lastmod' => optional($g->updated_at)->toAtomString(),
            'priority' => '0.6',
            'changefreq' => 'monthly',
        ]));

        BlogPost::published()->get(['slug', 'updated_at'])->each(fn ($b) => $urls->push([
            'loc' => route('blog.show', $b->slug),
            'lastmod' => optional($b->updated_at)->toAtomString(),
            'priority' => '0.7',
            'changefreq' => 'weekly',
        ]));

        Page::active()->get(['slug', 'updated_at'])->each(fn ($pg) => $urls->push([
            'loc' => route('page.show', $pg->slug),
            'lastmod' => optional($pg->updated_at)->toAtomString(),
            'priority' => '0.6',
            'changefreq' => 'monthly',
        ]));

        return response()
            ->view('frontend.seo.sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots()
    {
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin/',
            'Disallow: /staff/',
            'Disallow: /portal/',
            'Disallow: /api/',
            '',
            'Sitemap: ' . url('/sitemap.xml'),
        ]);

        return response($content, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function rss()
    {
        $posts = BlogPost::published()->orderByDesc('published_at')->limit(20)->get();

        return response()
            ->view('frontend.seo.rss', compact('posts'))
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}

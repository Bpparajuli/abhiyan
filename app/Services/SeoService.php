<?php

namespace App\Services;

use App\Models\Content\BlogPost;
use App\Models\Travel\Package;

class SeoService
{
    public function organizationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'TravelAgency',
            'name' => content('site.name', config('app.name', 'Abhiyan Travel Agency')),
            'url' => url('/'),
            'email' => content('contact.email', config('finance.company.email')),
            'telephone' => content('contact.phone', config('finance.company.phone')),
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => content('contact.address', 'Kathmandu, Nepal'),
            ],
        ];
    }

    public function packageSchema(Package $package): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'TouristTrip',
            'name' => $package->seo_title ?: $package->name,
            'description' => $package->meta_description ?: $package->short_description,
            'url' => route('packages.show', $package->slug),
            'image' => $package->featured_image_url,
            'offers' => [
                '@type' => 'Offer',
                'price' => (float) $package->final_price,
                'priceCurrency' => $package->currency ?: config('finance.base_currency', 'USD'),
                'availability' => $package->is_active ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            ],
        ];
    }

    public function articleSchema(BlogPost $post): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $post->title,
            'description' => $post->excerpt,
            'image' => $post->featured_image_url,
            'datePublished' => optional($post->published_at)->toIso8601String(),
            'dateModified' => optional($post->updated_at)->toIso8601String(),
            'url' => route('blog.show', $post->slug),
        ];
    }

    /**
     * Render safe JSON-LD script block.
     */
    public function renderJsonLd(array $schema): string
    {
        return '<script type="application/ld+json">'
            . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG)
            . '</script>';
    }
}

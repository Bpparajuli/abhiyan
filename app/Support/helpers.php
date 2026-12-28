<?php

use App\Models\SiteContent;
use Illuminate\Support\Facades\Storage;

if (!function_exists('content')) {
    /**
     * Get a CMS-managed content value (falls back to schema default / given fallback).
     */
    function content(string $key, $default = null)
    {
        return SiteContent::getValue($key, $default);
    }
}

if (!function_exists('content_bool')) {
    function content_bool(string $key, bool $default = true): bool
    {
        $value = SiteContent::getValue($key, $default ? '1' : '0');

        return filter_var($value, FILTER_VALIDATE_BOOLEAN);
    }
}

if (!function_exists('media_url')) {
    /**
     * Resolve a stored media path (public disk) or absolute URL to a public URL,
     * with a safe fallback image when the file is missing.
     */
    function media_url(?string $path, string $fallback = 'images/placeholder.jpg'): string
    {
        $path = trim((string) $path);

        if ($path !== '') {
            if (preg_match('#^https?://#i', $path)) {
                return $path;
            }

            $relative = ltrim($path, '/');
            if (Storage::disk('public')->exists($relative)) {
                return asset('storage/' . $relative);
            }
        }

        return asset($fallback);
    }
}

if (!function_exists('content_html')) {
    /**
     * Render rich-text content through the HTML sanitizer.
     */
    function content_html(?string $html): string
    {
        return \App\Support\HtmlSanitizer::clean($html);
    }
}

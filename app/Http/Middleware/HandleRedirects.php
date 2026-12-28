<?php

namespace App\Http\Middleware;

use App\Models\Cms\UrlRedirect;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class HandleRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->isMethod('GET') || $request->is('admin/*', 'staff/*', 'api/*')) {
            return $next($request);
        }

        try {
            $redirects = Cache::remember('cms_url_redirects', 600, function () {
                if (!Schema::hasTable('url_redirects')) {
                    return [];
                }

                return UrlRedirect::where('is_active', true)
                    ->get(['id', 'source_path', 'target_path', 'status_code'])
                    ->keyBy('source_path')
                    ->toArray();
            });
        } catch (\Throwable $e) {
            return $next($request);
        }

        $path = UrlRedirect::normalizePath($request->getPathInfo());
        if (isset($redirects[$path])) {
            $rule = $redirects[$path];
            $target = $rule['target_path'];

            // Guard against unsafe redirect schemes.
            if (preg_match('#^(https?://|/)#i', $target)) {
                UrlRedirect::where('id', $rule['id'])->increment('hits');

                return redirect($target, in_array((int) $rule['status_code'], [301, 302], true) ? (int) $rule['status_code'] : 301);
            }
        }

        return $next($request);
    }
}

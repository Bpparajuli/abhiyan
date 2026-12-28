<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EditorAccessMiddleware
{
    public function handle(Request $request, Closure $next, string $module): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->isAdmin()) {
            return $next($request);
        }

        if (!$user->hasModuleAccess($module)) {
            abort(403, 'You do not have access to this module.');
        }

        $routeParam = $this->resolveRouteParam($request, $module);
        if ($routeParam !== null) {
            $model = $routeParam instanceof Model
                ? $routeParam
                : (($modelClass = $this->getModelClass($module)) ? $modelClass::find($routeParam) : null);

            if ($model && !$user->canEditModel($model, $module)) {
                abort(403, 'You do not have permission to edit this item.');
            }
        }

        return $next($request);
    }

    private function resolveRouteParam(Request $request, string $module): mixed
    {
        $singular = rtrim($module, 's');

        return $request->route($module) ?? $request->route($singular);
    }

    private function getModelClass(string $module): ?string
    {
        $models = [
            'packages' => \App\Models\Travel\Package::class,
            'hotels' => \App\Models\Travel\Hotel::class,
            'transports' => \App\Models\Travel\Transport::class,
            'rentals' => \App\Models\Travel\Rental::class,
            'guides' => \App\Models\Travel\GuideProfile::class,
            'blog' => \App\Models\Content\BlogPost::class,
            'pages' => \App\Models\Content\Page::class,
        ];

        return $models[$module] ?? null;
    }
}

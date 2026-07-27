<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EditorAccessMiddleware
{
    public function handle(Request $request, Closure $next, $module)
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $next($request);
        }

        $modelId = $request->route($module);
        if ($modelId) {
            $modelClass = $this->getModelClass($module);
            $model = $modelClass::find($modelId);

            if ($model && !$user->canEditModel($model, $module)) {
                abort(403, 'You do not have permission to edit this item.');
            }
        }

        if (!$user->hasModuleAccess($module)) {
            abort(403, 'You do not have access to this module.');
        }

        return $next($request);
    }

    private function getModelClass($module)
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

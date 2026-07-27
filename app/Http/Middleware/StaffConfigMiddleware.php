<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class StaffConfigMiddleware
{
    public function handle(Request $request, Closure $next, $module)
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return $next($request);
        }

        if (!$user->hasModuleAccess($module)) {
            abort(403, 'You do not have access to this module.');
        }

        return $next($request);
    }
}

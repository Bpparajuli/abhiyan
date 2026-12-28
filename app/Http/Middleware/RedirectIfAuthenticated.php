<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Redirect an authenticated user to the dashboard matching their role.
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();

                $target = $user && method_exists($user, 'isAdmin') && $user->isAdmin()
                    ? route('admin.dashboard')
                    : ($user && $user->role === 'customer'
                        ? route('portal.dashboard')
                        : route('staff.dashboard'));

                return redirect($target);
            }
        }

        return $next($request);
    }
}

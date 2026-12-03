<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class InactivityLogout
{
    /**
     * Log the user out after the configured number of idle minutes.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $lifetime = (int) config('session.lifetime', 15);
            $timeout = $lifetime * 60;
            $lastActivity = (int) $request->session()->get('last_activity_at', 0);

            if ($lastActivity > 0 && (time() - $lastActivity) > $timeout) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => "You have been logged out after {$lifetime} minutes of inactivity.",
                    ], 401);
                }

                return redirect()->route('login')->with(
                    'status',
                    "You have been logged out after {$lifetime} minutes of inactivity."
                );
            }

            $request->session()->put('last_activity_at', time());
        }

        return $next($request);
    }
}

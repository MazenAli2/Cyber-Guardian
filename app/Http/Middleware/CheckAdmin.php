<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // If accessing Admin Area
        if ($request->is('admin*')) {
            if (!$user->is_admin) {
                // Regular user trying to access admin area -> redirect to user dashboard
                return redirect()->route('dashboard');
            }
            // Admin accessing admin area -> allow
            return $next($request);
        }

        // If accessing User Dashboard (assuming this middleware is applied there)
        if ($request->routeIs('dashboard')) {
            if ($user->is_admin) {
                // Admin trying to access user dashboard -> redirect to admin dashboard
                return redirect()->route('admin.dashboard');
            }
            // Regular user accessing user dashboard -> allow
            return $next($request);
        }

        return $next($request);
    }
}

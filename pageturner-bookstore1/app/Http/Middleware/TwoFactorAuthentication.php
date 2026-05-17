<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorAuthentication
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // If user is authenticated and has 2FA enabled
        if ($user && $user->two_factor_enabled) {
            // Check if 2FA is not verified yet in this session
            if (!session('2fa_verified')) {
                // Allow access to 2FA verification routes
                if ($request->routeIs('two-factor.challenge') || 
                    $request->routeIs('two-factor.verify') ||
                    $request->routeIs('logout')) {
                    return $next($request);
                }

                // Redirect to 2FA challenge
                return redirect()->route('two-factor.challenge');
            }
        }

        return $next($request);
    }
}
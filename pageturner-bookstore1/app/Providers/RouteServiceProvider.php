<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/dashboard';

    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Public routes - 30 requests per minute
        RateLimiter::for('public', function (Request $request) {
            return Limit::perMinute(30)
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'message' => 'Too many requests. Please try again later.',
                        'retry_after' => $headers['Retry-After'] ?? 60,
                    ], 429, $headers);
                });
        });

        // Standard authenticated users - 60 requests per minute
        RateLimiter::for('standard', function (Request $request) {
            $user = $request->user();
            
            if (!$user) {
                return Limit::perMinute(30)->by($request->ip());
            }

            return Limit::perMinute(60)
                ->by($user->id)
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'message' => 'Rate limit exceeded. Please slow down.',
                        'retry_after' => $headers['Retry-After'] ?? 60,
                    ], 429, $headers);
                });
        });

        // Premium users - 300 requests per minute
        RateLimiter::for('premium', function (Request $request) {
            $user = $request->user();
            
            if (!$user) {
                return Limit::perMinute(30)->by($request->ip());
            }

            // Check if user is premium (you can add a 'is_premium' field to users table)
            $limit = 60; // default
            
            if ($user->isAdmin()) {
                $limit = 1000;
            }

            return Limit::perMinute($limit)->by($user->id);
        });

        // Auth routes - strict limiting (10 per minute)
        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute(10)
                ->by($request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->json([
                        'message' => 'Too many login attempts. Please try again later.',
                        'retry_after' => $headers['Retry-After'] ?? 60,
                    ], 429, $headers);
                });
        });

        // Per-second rate limiting for burst protection
        RateLimiter::for('burst-protection', function (Request $request) {
            return [
                Limit::perSecond(5)->by($request->user()?->id ?: $request->ip()),
                Limit::perMinute(100)->by($request->user()?->id ?: $request->ip()),
            ];
        });

        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
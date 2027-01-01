<?php

declare(strict_types=1);

namespace Apps\Auth\Providers;

use Heritage\Cache\RateLimiting\Limit;
use Heritage\Http\Request;
use Heritage\Support\Facades\RateLimiter;
use Heritage\Support\Facades\Route;
use Heritage\Support\ServiceProvider;
use Heritage\Support\Str;

/**
 * Class AuthAppServiceProvider
 *
 * Service provider for the native authentication delivery surface (`apps/auth`).
 * Loads native Ugarit authentication routes and configures security rate limiters
 * without relying on Fortify.
 */
class AuthAppServiceProvider extends ServiceProvider
{
    /**
     * Register any authentication surface services.
     *
     * @return void
     */
    public function register(): void
    {
        // Native auth surface bindings
    }

    /**
     * Bootstrap native authentication routes and rate limiters.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->configureRateLimiting();
        $this->loadAuthRoutes();
    }

    /**
     * Register native authentication routes owned by `apps/auth`.
     *
     * @return void
     */
    private function loadAuthRoutes(): void
    {
        $routesPath = base_path('apps/auth/routes/web.php');

        if (is_file($routesPath)) {
            Route::middleware('web')->group($routesPath);
        }
    }

    /**
     * Configure rate limiting for native login and two-factor verification endpoints.
     *
     * @return void
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('login', function (Request $request) {
            $identifier = (string) ($request->input('identifier') ?? $request->input('email') ?? '');
            $throttleKey = Str::transliterate(Str::lower($identifier).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });
    }
}

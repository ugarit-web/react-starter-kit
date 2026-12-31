<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Providers;

use Heritage\Support\ServiceProvider;

/**
 * Class AuthenticationServiceProvider
 *
 * Registers and bootstraps all resources owned by the Authentication artifact:
 * routes, migrations, guards, and console-facing seeders.
 */
class AuthenticationServiceProvider extends ServiceProvider
{
    /**
     * Register authentication-specific bindings into the IoC container.
     *
     * @return void
     */
    public function register(): void
    {
        // Bind authentication-specific services here
    }

    /**
     * Bootstrap migrations, routes, and configuration for the Authentication artifact.
     *
     * @return void
     */
    public function boot(): void
    {
        //
    }
}

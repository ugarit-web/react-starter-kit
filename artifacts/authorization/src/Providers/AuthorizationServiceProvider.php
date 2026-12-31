<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Providers;

use Heritage\Support\ServiceProvider;

/**
 * Class AuthorizationServiceProvider
 *
 * Service provider of the Authorization artifact domain. The kernel loads the artifact's
 * resources by convention: its config files, migrations, translations (authorization::file.key),
 * views (authorization::view) and routes/web.php and routes/api.php.
 */
class AuthorizationServiceProvider extends ServiceProvider
{
    /**
     * Register authorization domain services into the IoC container.
     *
     * Bind interfaces, singletons, or any service-level dependencies here.
     *
     * @return void
     */
    public function register(): void
    {
        // Authorization service bindings
    }

    /**
     * Bootstrap authorization domain services.
     *
     * This method is called after all providers have been registered.
     *
     * @return void
     */
    public function boot(): void
    {
        // Authorization bootstrapping beyond the resources the kernel loads
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Providers;

use Heritage\Support\ServiceProvider;

/**
 * Class RegistryServiceProvider
 *
 * Service provider of the Registry artifact domain. The kernel loads the artifact's
 * resources by convention: its config files, migrations, translations (registry::file.key),
 * views (registry::view) and routes/web.php and routes/api.php.
 */
class RegistryServiceProvider extends ServiceProvider
{
    /**
     * Register registry domain services into the IoC container.
     *
     * Bind interfaces, singletons, or any service-level dependencies here.
     *
     * @return void
     */
    public function register(): void
    {
        // Registry service bindings
    }

    /**
     * Bootstrap registry domain services.
     *
     * This method is called after all providers have been registered.
     *
     * @return void
     */
    public function boot(): void
    {
        // Registry bootstrapping beyond the resources the kernel loads
    }
}

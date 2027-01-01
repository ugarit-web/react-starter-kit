<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Contacts\Providers;

use Heritage\Support\ServiceProvider;

/**
 * Class ContactsServiceProvider
 *
 * Service provider of the Contacts artifact domain. The kernel loads the artifact's
 * resources by convention: its config files, migrations, translations (contacts::file.key),
 * views (contacts::view) and routes/web.php and routes/api.php.
 */
class ContactsServiceProvider extends ServiceProvider
{
    /**
     * Register contacts domain services into the IoC container.
     *
     * Bind interfaces, singletons, or any service-level dependencies here.
     *
     * @return void
     */
    public function register(): void
    {
        // Contacts service bindings
    }

    /**
     * Bootstrap contacts domain services.
     *
     * This method is called after all providers have been registered.
     *
     * @return void
     */
    public function boot(): void
    {
        // Contacts bootstrapping beyond the resources the kernel loads
    }
}

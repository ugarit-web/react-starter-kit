<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Providers;

use Heritage\Support\ServiceProvider;
use Ugarit\Artifacts\Identity\Database\Seeders\IdentityDatabaseSeeder;
use Ugarit\Artifacts\Identity\Contracts\Repositories\Actor\ActorRepositoryInterface;
use Ugarit\Artifacts\Identity\Support\ActorContext;
use Ugarit\Artifacts\Identity\Support\EntityModelResolver;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Class IdentityServiceProvider
 *
 * Service provider registering and configuring Identity & Authentication artifact resources.
 */
class IdentityServiceProvider extends ServiceProvider
{
    /**
     * Register services into the IoC container.
     *
     * @return void
     */
    public function register(): void
    {
        // Bind the EntityModelResolver singleton with the default single-file override map
        $this->app->singleton(EntityModelResolver::class, function (): EntityModelResolver {
            $resolver = new EntityModelResolver();

            // Register concrete single-file model overrides that take priority over VirtualEntity
            $resolver->register('individual', User::class);

            return $resolver;
        });

        // Bind the ActorContext singleton tracking the active operational Actor in session
        $this->app->singleton(ActorContext::class, function ($app): ActorContext {
            return new ActorContext(
                $app->make('session.store'),
                $app->make(ActorRepositoryInterface::class),
            );
        });
    }

    /**
     * Bootstrap migrations, seeders, and configurations.
     *
     * @return void
     */
    public function boot(): void
    {
        // Register artifact seeder entrypoint in the global seeder registry
    }
}

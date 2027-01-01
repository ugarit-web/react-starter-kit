<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Repositories\User;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Users\Contracts\Repositories\User\UserRepositoryInterface;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Persistence of User records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<User>
 */
class UserRepository extends ModelRepository implements UserRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  User  $model
     */
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    /**
     * Eager-load user translations and contact/actor fallbacks so listings
     * render readable names without N+1 queries.
     *
     * @return \Heritage\Database\Eloquent\Builder<User>
     */
    public function query(): \Heritage\Database\Eloquent\Builder
    {
        return parent::query()->with([
            'translations',
            'entity.contacts',
            'entity.actors',
        ]);
    }

    /**
     * Determine if a user exists with the given username.
     *
     * @param string $username
     * @return bool
     */
    public function existsByUsername(string $username): bool
    {
        return $this->model->newQuery()->where('username', $username)->exists();
    }

    /**
     * Find a user by username.
     *
     * @param string $username
     * @return User|null
     */
    public function findByUsername(string $username): ?User
    {
        return $this->model->newQuery()->where('username', $username)->first();
    }
}

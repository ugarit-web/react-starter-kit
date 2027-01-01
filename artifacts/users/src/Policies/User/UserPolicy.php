<?php

namespace Ugarit\Artifacts\Users\Policies\User;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Who may do what with User records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class UserPolicy
{
    /**
     * List User records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a User.
     *
     * @param  Actor  $actor
     * @param  User  $model
     * @return bool
     */
    public function view(Actor $actor, User $model): bool
    {
        return true;
    }

    /**
     * Create a User.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a User.
     *
     * @param  Actor  $actor
     * @param  User  $model
     * @return bool
     */
    public function update(Actor $actor, User $model): bool
    {
        return true;
    }

    /**
     * Save a User: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  User|null  $model
     * @return bool
     */
    public function save(Actor $actor, ?User $model = null): bool
    {
        return $model === null ? $this->create($actor) : $this->update($actor, $model);
    }

    /**
     * Delete a User.
     *
     * @param  Actor  $actor
     * @param  User  $model
     * @return bool
     */
    public function delete(Actor $actor, User $model): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted User.
     *
     * @param  Actor  $actor
     * @param  User  $model
     * @return bool
     */
    public function restore(Actor $actor, User $model): bool
    {
        return true;
    }

    /**
     * Permanently delete a User.
     *
     * @param  Actor  $actor
     * @param  User  $model
     * @return bool
     */
    public function forceDelete(Actor $actor, User $model): bool
    {
        return true;
    }
}

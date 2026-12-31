<?php

namespace Ugarit\Artifacts\Authorization\Policies\Permission;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Authorization\Models\Permission;

/**
 * Who may do what with Permission records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class PermissionPolicy
{
    /**
     * List Permission records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a Permission.
     *
     * @param  Actor  $actor
     * @param  Permission  $permission
     * @return bool
     */
    public function view(Actor $actor, Permission $permission): bool
    {
        return true;
    }

    /**
     * Create a Permission.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a Permission.
     *
     * @param  Actor  $actor
     * @param  Permission  $permission
     * @return bool
     */
    public function update(Actor $actor, Permission $permission): bool
    {
        return true;
    }

    /**
     * Save a Permission: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Permission|null  $permission
     * @return bool
     */
    public function save(Actor $actor, ?Permission $permission = null): bool
    {
        return $permission === null ? $this->create($actor) : $this->update($actor, $permission);
    }

    /**
     * Delete a Permission.
     *
     * @param  Actor  $actor
     * @param  Permission  $permission
     * @return bool
     */
    public function delete(Actor $actor, Permission $permission): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Permission.
     *
     * @param  Actor  $actor
     * @param  Permission  $permission
     * @return bool
     */
    public function restore(Actor $actor, Permission $permission): bool
    {
        return true;
    }

    /**
     * Permanently delete a Permission.
     *
     * @param  Actor  $actor
     * @param  Permission  $permission
     * @return bool
     */
    public function forceDelete(Actor $actor, Permission $permission): bool
    {
        return true;
    }

    /**
     * Add, edit or delete the translations of Permission records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function translate(Actor $actor): bool
    {
        return true;
    }
}

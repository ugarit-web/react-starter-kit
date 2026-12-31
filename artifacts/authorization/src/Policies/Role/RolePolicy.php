<?php

namespace Ugarit\Artifacts\Authorization\Policies\Role;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Authorization\Models\Role;

/**
 * Who may do what with Role records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class RolePolicy
{
    /**
     * List Role records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a Role.
     *
     * @param  Actor  $actor
     * @param  Role  $role
     * @return bool
     */
    public function view(Actor $actor, Role $role): bool
    {
        return true;
    }

    /**
     * Create a Role.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a Role.
     *
     * @param  Actor  $actor
     * @param  Role  $role
     * @return bool
     */
    public function update(Actor $actor, Role $role): bool
    {
        return true;
    }

    /**
     * Save a Role: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Role|null  $role
     * @return bool
     */
    public function save(Actor $actor, ?Role $role = null): bool
    {
        return $role === null ? $this->create($actor) : $this->update($actor, $role);
    }

    /**
     * Delete a Role.
     *
     * @param  Actor  $actor
     * @param  Role  $role
     * @return bool
     */
    public function delete(Actor $actor, Role $role): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Role.
     *
     * @param  Actor  $actor
     * @param  Role  $role
     * @return bool
     */
    public function restore(Actor $actor, Role $role): bool
    {
        return true;
    }

    /**
     * Permanently delete a Role.
     *
     * @param  Actor  $actor
     * @param  Role  $role
     * @return bool
     */
    public function forceDelete(Actor $actor, Role $role): bool
    {
        return true;
    }

    /**
     * Add, edit or delete the translations of Role records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function translate(Actor $actor): bool
    {
        return true;
    }
}

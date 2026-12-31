<?php

namespace Ugarit\Artifacts\Authorization\Policies\RolePermission;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Authorization\Models\RolePermission;

/**
 * Who may do what with RolePermission records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class RolePermissionPolicy
{
    /**
     * List RolePermission records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a RolePermission.
     *
     * @param  Actor  $actor
     * @param  RolePermission  $rolePermission
     * @return bool
     */
    public function view(Actor $actor, RolePermission $rolePermission): bool
    {
        return true;
    }

    /**
     * Create a RolePermission.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a RolePermission.
     *
     * @param  Actor  $actor
     * @param  RolePermission  $rolePermission
     * @return bool
     */
    public function update(Actor $actor, RolePermission $rolePermission): bool
    {
        return true;
    }

    /**
     * Save a RolePermission: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  RolePermission|null  $rolePermission
     * @return bool
     */
    public function save(Actor $actor, ?RolePermission $rolePermission = null): bool
    {
        return $rolePermission === null ? $this->create($actor) : $this->update($actor, $rolePermission);
    }

    /**
     * Delete a RolePermission.
     *
     * @param  Actor  $actor
     * @param  RolePermission  $rolePermission
     * @return bool
     */
    public function delete(Actor $actor, RolePermission $rolePermission): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted RolePermission.
     *
     * @param  Actor  $actor
     * @param  RolePermission  $rolePermission
     * @return bool
     */
    public function restore(Actor $actor, RolePermission $rolePermission): bool
    {
        return true;
    }

    /**
     * Permanently delete a RolePermission.
     *
     * @param  Actor  $actor
     * @param  RolePermission  $rolePermission
     * @return bool
     */
    public function forceDelete(Actor $actor, RolePermission $rolePermission): bool
    {
        return true;
    }
}

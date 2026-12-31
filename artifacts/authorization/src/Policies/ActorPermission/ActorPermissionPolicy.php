<?php

namespace Ugarit\Artifacts\Authorization\Policies\ActorPermission;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Authorization\Models\ActorPermission;

/**
 * Who may do what with ActorPermission records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class ActorPermissionPolicy
{
    /**
     * List ActorPermission records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a ActorPermission.
     *
     * @param  Actor  $actor
     * @param  ActorPermission  $actorPermission
     * @return bool
     */
    public function view(Actor $actor, ActorPermission $actorPermission): bool
    {
        return true;
    }

    /**
     * Create a ActorPermission.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a ActorPermission.
     *
     * @param  Actor  $actor
     * @param  ActorPermission  $actorPermission
     * @return bool
     */
    public function update(Actor $actor, ActorPermission $actorPermission): bool
    {
        return true;
    }

    /**
     * Save a ActorPermission: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  ActorPermission|null  $actorPermission
     * @return bool
     */
    public function save(Actor $actor, ?ActorPermission $actorPermission = null): bool
    {
        return $actorPermission === null ? $this->create($actor) : $this->update($actor, $actorPermission);
    }

    /**
     * Delete a ActorPermission.
     *
     * @param  Actor  $actor
     * @param  ActorPermission  $actorPermission
     * @return bool
     */
    public function delete(Actor $actor, ActorPermission $actorPermission): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted ActorPermission.
     *
     * @param  Actor  $actor
     * @param  ActorPermission  $actorPermission
     * @return bool
     */
    public function restore(Actor $actor, ActorPermission $actorPermission): bool
    {
        return true;
    }

    /**
     * Permanently delete a ActorPermission.
     *
     * @param  Actor  $actor
     * @param  ActorPermission  $actorPermission
     * @return bool
     */
    public function forceDelete(Actor $actor, ActorPermission $actorPermission): bool
    {
        return true;
    }
}

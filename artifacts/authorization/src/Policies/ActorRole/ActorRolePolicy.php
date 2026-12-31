<?php

namespace Ugarit\Artifacts\Authorization\Policies\ActorRole;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Authorization\Models\ActorRole;

/**
 * Who may do what with ActorRole records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class ActorRolePolicy
{
    /**
     * List ActorRole records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a ActorRole.
     *
     * @param  Actor  $actor
     * @param  ActorRole  $actorRole
     * @return bool
     */
    public function view(Actor $actor, ActorRole $actorRole): bool
    {
        return true;
    }

    /**
     * Create a ActorRole.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a ActorRole.
     *
     * @param  Actor  $actor
     * @param  ActorRole  $actorRole
     * @return bool
     */
    public function update(Actor $actor, ActorRole $actorRole): bool
    {
        return true;
    }

    /**
     * Save a ActorRole: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  ActorRole|null  $actorRole
     * @return bool
     */
    public function save(Actor $actor, ?ActorRole $actorRole = null): bool
    {
        return $actorRole === null ? $this->create($actor) : $this->update($actor, $actorRole);
    }

    /**
     * Delete a ActorRole.
     *
     * @param  Actor  $actor
     * @param  ActorRole  $actorRole
     * @return bool
     */
    public function delete(Actor $actor, ActorRole $actorRole): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted ActorRole.
     *
     * @param  Actor  $actor
     * @param  ActorRole  $actorRole
     * @return bool
     */
    public function restore(Actor $actor, ActorRole $actorRole): bool
    {
        return true;
    }

    /**
     * Permanently delete a ActorRole.
     *
     * @param  Actor  $actor
     * @param  ActorRole  $actorRole
     * @return bool
     */
    public function forceDelete(Actor $actor, ActorRole $actorRole): bool
    {
        return true;
    }
}

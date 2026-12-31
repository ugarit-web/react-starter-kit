<?php

namespace Ugarit\Artifacts\Taxonomy\Policies\Group;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Taxonomy\Models\Group;

/**
 * Who may do what with Group records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class GroupPolicy
{
    /**
     * List Group records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a Group.
     *
     * @param  Actor  $actor
     * @param  Group  $group
     * @return bool
     */
    public function view(Actor $actor, Group $group): bool
    {
        return true;
    }

    /**
     * Create a Group.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a Group.
     *
     * @param  Actor  $actor
     * @param  Group  $group
     * @return bool
     */
    public function update(Actor $actor, Group $group): bool
    {
        return true;
    }

    /**
     * Save a Group: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Group|null  $group
     * @return bool
     */
    public function save(Actor $actor, ?Group $group = null): bool
    {
        return $group === null ? $this->create($actor) : $this->update($actor, $group);
    }

    /**
     * Delete a Group.
     *
     * @param  Actor  $actor
     * @param  Group  $group
     * @return bool
     */
    public function delete(Actor $actor, Group $group): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Group.
     *
     * @param  Actor  $actor
     * @param  Group  $group
     * @return bool
     */
    public function restore(Actor $actor, Group $group): bool
    {
        return true;
    }

    /**
     * Permanently delete a Group.
     *
     * @param  Actor  $actor
     * @param  Group  $group
     * @return bool
     */
    public function forceDelete(Actor $actor, Group $group): bool
    {
        return true;
    }

    /**
     * Add, edit or delete the translations of Group records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function translate(Actor $actor): bool
    {
        return true;
    }
}

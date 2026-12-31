<?php

namespace Ugarit\Artifacts\Taxonomy\Policies\Behavior;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Taxonomy\Models\Behavior;

/**
 * Who may do what with Behavior records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class BehaviorPolicy
{
    /**
     * List Behavior records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a Behavior.
     *
     * @param  Actor  $actor
     * @param  Behavior  $behavior
     * @return bool
     */
    public function view(Actor $actor, Behavior $behavior): bool
    {
        return true;
    }

    /**
     * Create a Behavior.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a Behavior.
     *
     * @param  Actor  $actor
     * @param  Behavior  $behavior
     * @return bool
     */
    public function update(Actor $actor, Behavior $behavior): bool
    {
        return true;
    }

    /**
     * Save a Behavior: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Behavior|null  $behavior
     * @return bool
     */
    public function save(Actor $actor, ?Behavior $behavior = null): bool
    {
        return $behavior === null ? $this->create($actor) : $this->update($actor, $behavior);
    }

    /**
     * Delete a Behavior.
     *
     * @param  Actor  $actor
     * @param  Behavior  $behavior
     * @return bool
     */
    public function delete(Actor $actor, Behavior $behavior): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Behavior.
     *
     * @param  Actor  $actor
     * @param  Behavior  $behavior
     * @return bool
     */
    public function restore(Actor $actor, Behavior $behavior): bool
    {
        return true;
    }

    /**
     * Permanently delete a Behavior.
     *
     * @param  Actor  $actor
     * @param  Behavior  $behavior
     * @return bool
     */
    public function forceDelete(Actor $actor, Behavior $behavior): bool
    {
        return true;
    }
}

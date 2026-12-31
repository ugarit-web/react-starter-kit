<?php

namespace Ugarit\Artifacts\Taxonomy\Policies\Classification;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Taxonomy\Models\Classification;

/**
 * Who may do what with Classification records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class ClassificationPolicy
{
    /**
     * List Classification records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a Classification.
     *
     * @param  Actor  $actor
     * @param  Classification  $classification
     * @return bool
     */
    public function view(Actor $actor, Classification $classification): bool
    {
        return true;
    }

    /**
     * Create a Classification.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a Classification.
     *
     * @param  Actor  $actor
     * @param  Classification  $classification
     * @return bool
     */
    public function update(Actor $actor, Classification $classification): bool
    {
        return true;
    }

    /**
     * Save a Classification: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Classification|null  $classification
     * @return bool
     */
    public function save(Actor $actor, ?Classification $classification = null): bool
    {
        return $classification === null ? $this->create($actor) : $this->update($actor, $classification);
    }

    /**
     * Delete a Classification.
     *
     * @param  Actor  $actor
     * @param  Classification  $classification
     * @return bool
     */
    public function delete(Actor $actor, Classification $classification): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Classification.
     *
     * @param  Actor  $actor
     * @param  Classification  $classification
     * @return bool
     */
    public function restore(Actor $actor, Classification $classification): bool
    {
        return true;
    }

    /**
     * Permanently delete a Classification.
     *
     * @param  Actor  $actor
     * @param  Classification  $classification
     * @return bool
     */
    public function forceDelete(Actor $actor, Classification $classification): bool
    {
        return true;
    }
}

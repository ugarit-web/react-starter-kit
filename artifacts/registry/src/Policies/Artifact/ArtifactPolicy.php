<?php

namespace Ugarit\Artifacts\Registry\Policies\Artifact;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Registry\Models\Artifact;

/**
 * Who may do what with Artifact records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class ArtifactPolicy
{
    /**
     * List Artifact records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a Artifact.
     *
     * @param  Actor  $actor
     * @param  Artifact  $artifact
     * @return bool
     */
    public function view(Actor $actor, Artifact $artifact): bool
    {
        return true;
    }

    /**
     * Create a Artifact.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a Artifact.
     *
     * @param  Actor  $actor
     * @param  Artifact  $artifact
     * @return bool
     */
    public function update(Actor $actor, Artifact $artifact): bool
    {
        return true;
    }

    /**
     * Save a Artifact: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Artifact|null  $artifact
     * @return bool
     */
    public function save(Actor $actor, ?Artifact $artifact = null): bool
    {
        return $artifact === null ? $this->create($actor) : $this->update($actor, $artifact);
    }

    /**
     * Delete a Artifact.
     *
     * @param  Actor  $actor
     * @param  Artifact  $artifact
     * @return bool
     */
    public function delete(Actor $actor, Artifact $artifact): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Artifact.
     *
     * @param  Actor  $actor
     * @param  Artifact  $artifact
     * @return bool
     */
    public function restore(Actor $actor, Artifact $artifact): bool
    {
        return true;
    }

    /**
     * Permanently delete a Artifact.
     *
     * @param  Actor  $actor
     * @param  Artifact  $artifact
     * @return bool
     */
    public function forceDelete(Actor $actor, Artifact $artifact): bool
    {
        return true;
    }

    /**
     * Add, edit or delete the translations of Artifact records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function translate(Actor $actor): bool
    {
        return true;
    }
}

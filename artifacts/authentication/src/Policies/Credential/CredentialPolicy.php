<?php

namespace Ugarit\Artifacts\Authentication\Policies\Credential;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Authentication\Models\Credential;

/**
 * Who may do what with Credential records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class CredentialPolicy
{
    /**
     * List Credential records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a Credential.
     *
     * @param  Actor  $actor
     * @param  Credential  $credential
     * @return bool
     */
    public function view(Actor $actor, Credential $credential): bool
    {
        return true;
    }

    /**
     * Create a Credential.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a Credential.
     *
     * @param  Actor  $actor
     * @param  Credential  $credential
     * @return bool
     */
    public function update(Actor $actor, Credential $credential): bool
    {
        return true;
    }

    /**
     * Save a Credential: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Credential|null  $credential
     * @return bool
     */
    public function save(Actor $actor, ?Credential $credential = null): bool
    {
        return $credential === null ? $this->create($actor) : $this->update($actor, $credential);
    }

    /**
     * Delete a Credential.
     *
     * @param  Actor  $actor
     * @param  Credential  $credential
     * @return bool
     */
    public function delete(Actor $actor, Credential $credential): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Credential.
     *
     * @param  Actor  $actor
     * @param  Credential  $credential
     * @return bool
     */
    public function restore(Actor $actor, Credential $credential): bool
    {
        return true;
    }

    /**
     * Permanently delete a Credential.
     *
     * @param  Actor  $actor
     * @param  Credential  $credential
     * @return bool
     */
    public function forceDelete(Actor $actor, Credential $credential): bool
    {
        return true;
    }
}

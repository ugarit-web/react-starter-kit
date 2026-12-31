<?php

namespace Ugarit\Artifacts\Authentication\Policies\PersonalAccessToken;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Authentication\Models\PersonalAccessToken;

/**
 * Who may do what with PersonalAccessToken records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class PersonalAccessTokenPolicy
{
    /**
     * List PersonalAccessToken records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a PersonalAccessToken.
     *
     * @param  Actor  $actor
     * @param  PersonalAccessToken  $personalAccessToken
     * @return bool
     */
    public function view(Actor $actor, PersonalAccessToken $personalAccessToken): bool
    {
        return true;
    }

    /**
     * Create a PersonalAccessToken.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a PersonalAccessToken.
     *
     * @param  Actor  $actor
     * @param  PersonalAccessToken  $personalAccessToken
     * @return bool
     */
    public function update(Actor $actor, PersonalAccessToken $personalAccessToken): bool
    {
        return true;
    }

    /**
     * Save a PersonalAccessToken: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  PersonalAccessToken|null  $personalAccessToken
     * @return bool
     */
    public function save(Actor $actor, ?PersonalAccessToken $personalAccessToken = null): bool
    {
        return $personalAccessToken === null ? $this->create($actor) : $this->update($actor, $personalAccessToken);
    }

    /**
     * Delete a PersonalAccessToken.
     *
     * @param  Actor  $actor
     * @param  PersonalAccessToken  $personalAccessToken
     * @return bool
     */
    public function delete(Actor $actor, PersonalAccessToken $personalAccessToken): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted PersonalAccessToken.
     *
     * @param  Actor  $actor
     * @param  PersonalAccessToken  $personalAccessToken
     * @return bool
     */
    public function restore(Actor $actor, PersonalAccessToken $personalAccessToken): bool
    {
        return true;
    }

    /**
     * Permanently delete a PersonalAccessToken.
     *
     * @param  Actor  $actor
     * @param  PersonalAccessToken  $personalAccessToken
     * @return bool
     */
    public function forceDelete(Actor $actor, PersonalAccessToken $personalAccessToken): bool
    {
        return true;
    }
}

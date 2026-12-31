<?php

namespace Ugarit\Artifacts\Authentication\Policies\Password;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Authentication\Models\Password;

/**
 * Who may do what with Password records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class PasswordPolicy
{
    /**
     * List Password records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a Password.
     *
     * @param  Actor  $actor
     * @param  Password  $password
     * @return bool
     */
    public function view(Actor $actor, Password $password): bool
    {
        return true;
    }

    /**
     * Create a Password.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a Password.
     *
     * @param  Actor  $actor
     * @param  Password  $password
     * @return bool
     */
    public function update(Actor $actor, Password $password): bool
    {
        return true;
    }

    /**
     * Save a Password: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Password|null  $password
     * @return bool
     */
    public function save(Actor $actor, ?Password $password = null): bool
    {
        return $password === null ? $this->create($actor) : $this->update($actor, $password);
    }

    /**
     * Delete a Password.
     *
     * @param  Actor  $actor
     * @param  Password  $password
     * @return bool
     */
    public function delete(Actor $actor, Password $password): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Password.
     *
     * @param  Actor  $actor
     * @param  Password  $password
     * @return bool
     */
    public function restore(Actor $actor, Password $password): bool
    {
        return true;
    }

    /**
     * Permanently delete a Password.
     *
     * @param  Actor  $actor
     * @param  Password  $password
     * @return bool
     */
    public function forceDelete(Actor $actor, Password $password): bool
    {
        return true;
    }
}

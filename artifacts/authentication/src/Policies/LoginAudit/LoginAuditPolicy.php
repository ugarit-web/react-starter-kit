<?php

namespace Ugarit\Artifacts\Authentication\Policies\LoginAudit;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;

/**
 * Who may do what with LoginAudit records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class LoginAuditPolicy
{
    /**
     * List LoginAudit records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a LoginAudit.
     *
     * @param  Actor  $actor
     * @param  LoginAudit  $loginAudit
     * @return bool
     */
    public function view(Actor $actor, LoginAudit $loginAudit): bool
    {
        return true;
    }

    /**
     * Create a LoginAudit.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a LoginAudit.
     *
     * @param  Actor  $actor
     * @param  LoginAudit  $loginAudit
     * @return bool
     */
    public function update(Actor $actor, LoginAudit $loginAudit): bool
    {
        return true;
    }

    /**
     * Save a LoginAudit: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  LoginAudit|null  $loginAudit
     * @return bool
     */
    public function save(Actor $actor, ?LoginAudit $loginAudit = null): bool
    {
        return $loginAudit === null ? $this->create($actor) : $this->update($actor, $loginAudit);
    }

    /**
     * Delete a LoginAudit.
     *
     * @param  Actor  $actor
     * @param  LoginAudit  $loginAudit
     * @return bool
     */
    public function delete(Actor $actor, LoginAudit $loginAudit): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted LoginAudit.
     *
     * @param  Actor  $actor
     * @param  LoginAudit  $loginAudit
     * @return bool
     */
    public function restore(Actor $actor, LoginAudit $loginAudit): bool
    {
        return true;
    }

    /**
     * Permanently delete a LoginAudit.
     *
     * @param  Actor  $actor
     * @param  LoginAudit  $loginAudit
     * @return bool
     */
    public function forceDelete(Actor $actor, LoginAudit $loginAudit): bool
    {
        return true;
    }
}

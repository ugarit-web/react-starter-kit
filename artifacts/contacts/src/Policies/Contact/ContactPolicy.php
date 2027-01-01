<?php

namespace Ugarit\Artifacts\Contacts\Policies\Contact;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Contacts\Models\Contact;

/**
 * Who may do what with Contact records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class ContactPolicy
{
    /**
     * List Contact records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a Contact.
     *
     * @param  Actor  $actor
     * @param  Contact  $contact
     * @return bool
     */
    public function view(Actor $actor, Contact $contact): bool
    {
        return true;
    }

    /**
     * Create a Contact.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a Contact.
     *
     * @param  Actor  $actor
     * @param  Contact  $contact
     * @return bool
     */
    public function update(Actor $actor, Contact $contact): bool
    {
        return true;
    }

    /**
     * Save a Contact: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Contact|null  $contact
     * @return bool
     */
    public function save(Actor $actor, ?Contact $contact = null): bool
    {
        return $contact === null ? $this->create($actor) : $this->update($actor, $contact);
    }

    /**
     * Delete a Contact.
     *
     * @param  Actor  $actor
     * @param  Contact  $contact
     * @return bool
     */
    public function delete(Actor $actor, Contact $contact): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Contact.
     *
     * @param  Actor  $actor
     * @param  Contact  $contact
     * @return bool
     */
    public function restore(Actor $actor, Contact $contact): bool
    {
        return true;
    }

    /**
     * Permanently delete a Contact.
     *
     * @param  Actor  $actor
     * @param  Contact  $contact
     * @return bool
     */
    public function forceDelete(Actor $actor, Contact $contact): bool
    {
        return true;
    }
}

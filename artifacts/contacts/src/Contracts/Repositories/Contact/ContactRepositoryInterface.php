<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Contacts\Contracts\Repositories\Contact;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Contacts\Models\Contact;

/**
 * Repository contract of Contact, injected into its capabilities and bound to
 * ContactRepository by convention.
 *
 * @extends ModelRepositoryInterface<Contact>
 */
interface ContactRepositoryInterface extends ModelRepositoryInterface
{
    /**
     * Find a contact by its channel value (email or phone).
     *
     * @param string $value
     * @return Contact|null
     */
    public function findByValue(string $value): ?Contact;

    /**
     * Determine if a contact exists with the given channel value.
     *
     * @param string $value
     * @return bool
     */
    public function existsByValue(string $value): bool;
}

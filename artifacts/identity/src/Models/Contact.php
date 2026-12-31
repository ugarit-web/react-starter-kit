<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Models;

/**
 * Backwards compatibility bridge for the Contact model.
 * The canonical Contact model now resides in Ugarit\Artifacts\Contacts\Models\Contact.
 *
 * @deprecated Use \Ugarit\Artifacts\Contacts\Models\Contact directly.
 */
class Contact extends \Ugarit\Artifacts\Contacts\Models\Contact
{
}

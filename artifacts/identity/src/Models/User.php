<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Models;

/**
 * Backwards compatibility bridge for the User model.
 * The canonical User model now resides in Ugarit\Artifacts\Users\Models\User.
 *
 * @deprecated Use \Ugarit\Artifacts\Users\Models\User directly.
 */
class User extends \Ugarit\Artifacts\Users\Models\User
{
}

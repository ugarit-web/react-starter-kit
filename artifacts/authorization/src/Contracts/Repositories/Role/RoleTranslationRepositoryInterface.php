<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Contracts\Repositories\Role;

use Heritage\Contracts\Repositories\TranslationRepositoryInterface;

/**
 * Contract for the persistence of Role translations, addressed by locale code.
 */
interface RoleTranslationRepositoryInterface extends TranslationRepositoryInterface
{
    // Define translation-specific retrieval methods when required.
}

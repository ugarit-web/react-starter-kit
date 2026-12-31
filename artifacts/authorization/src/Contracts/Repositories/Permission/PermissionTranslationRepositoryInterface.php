<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Contracts\Repositories\Permission;

use Heritage\Contracts\Repositories\TranslationRepositoryInterface;

/**
 * Contract for the persistence of Permission translations, addressed by locale code.
 */
interface PermissionTranslationRepositoryInterface extends TranslationRepositoryInterface
{
    // Define translation-specific retrieval methods when required.
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Group;

use Heritage\Contracts\Repositories\TranslationRepositoryInterface;

/**
 * Contract for the persistence of Group translations, addressed by locale code.
 */
interface GroupTranslationRepositoryInterface extends TranslationRepositoryInterface
{
    // Define translation-specific retrieval methods when required.
}

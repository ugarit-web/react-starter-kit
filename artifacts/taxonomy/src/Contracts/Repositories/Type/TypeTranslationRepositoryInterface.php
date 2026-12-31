<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Type;

use Heritage\Contracts\Repositories\TranslationRepositoryInterface;

/**
 * Contract for the persistence of Type translations, addressed by locale code.
 */
interface TypeTranslationRepositoryInterface extends TranslationRepositoryInterface
{
    // Define translation-specific retrieval methods when required.
}

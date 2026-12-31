<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Contracts\Repositories\Model;

use Heritage\Contracts\Repositories\TranslationRepositoryInterface;

/**
 * Contract for the persistence of Model translations, addressed by locale code.
 */
interface ModelTranslationRepositoryInterface extends TranslationRepositoryInterface
{
    // Define translation-specific retrieval methods when required.
}

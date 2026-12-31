<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Contracts\Repositories\Actor;

use Heritage\Contracts\Repositories\TranslationRepositoryInterface;

/**
 * Contract for the persistence of Actor translations, addressed by locale code.
 */
interface ActorTranslationRepositoryInterface extends TranslationRepositoryInterface
{
    // Define translation-specific retrieval methods when required.
}

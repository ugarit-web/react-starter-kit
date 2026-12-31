<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Contracts\Repositories\Sector;

use Heritage\Contracts\Repositories\TranslationRepositoryInterface;

/**
 * Repository contract for the SectorTranslation entity.
 *
 * Extends the translation repository interface to inherit standard locale-addressed persistence.
 */
interface SectorTranslationRepositoryInterface extends TranslationRepositoryInterface
{
    // Define sector translation-specific retrieval methods when required.
}

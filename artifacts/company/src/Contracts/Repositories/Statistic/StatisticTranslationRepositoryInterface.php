<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Contracts\Repositories\Statistic;

use Heritage\Contracts\Repositories\TranslationRepositoryInterface;

/**
 * Repository contract for the StatisticTranslation entity.
 *
 * Extends the translation repository interface to inherit standard locale-addressed persistence.
 */
interface StatisticTranslationRepositoryInterface extends TranslationRepositoryInterface
{
    // Define statistic translation-specific retrieval methods when required.
}

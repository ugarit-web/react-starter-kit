<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Contracts\Repositories\Artifact;

use Heritage\Contracts\Repositories\TranslationRepositoryInterface;

/**
 * Contract for the persistence of Artifact translations, addressed by locale code.
 */
interface ArtifactTranslationRepositoryInterface extends TranslationRepositoryInterface
{
    // Define translation-specific retrieval methods when required.
}

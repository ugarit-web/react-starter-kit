<?php

namespace Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\Translation;

use Heritage\DTOs\DTO;

/**
 * DTO representing a Statistic translation in listing/read operations.
 *
 * Used as a structured output from use cases or repositories,
 * ensuring a consistent response shape independent of the database model.
 */
class IndexStatisticTranslationDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param int $id Translation identifier.
     * @param string $name Localized statistic name.
     * @param int $statistic_id Parent statistic reference.
     * @param int $locale_id Locale representing the translation language.
     * @param string $created_at Creation timestamp.
     * @param string $updated_at Last update timestamp.
     */
    public function __construct(
        public int $id,
        public string $name,
        public int $statistic_id,
        public int $locale_id,
        public string $created_at,
        public string $updated_at,
    ) {}
}

<?php

namespace Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\Translation;

use Heritage\DTOs\DTO;

/**
 * DTO used when creating or updating a Statistic translation.
 *
 * Extends the base TranslationDTO to integrate with the system's
 * localization workflow and translation handling conventions.
 */
class SaveStatisticTranslationDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param int|null $id Existing translation ID (null when creating).
     * @param int|null $statistic_id Parent statistic reference.
     * @param string $name Localized name value.
     * @param int|null $locale_id Locale identifier of this translation.
     */
    public function __construct(
        public ?int $id = null,
        public ?int $statistic_id = null,
        public string $name,
        public ?int $locale_id = null,
    ) {}

    /**
     * Indicates whether null attributes should be removed
     * before persisting the translation.
     */
    public function shouldFilterNulls(): bool
    {
        return true;
    }
}

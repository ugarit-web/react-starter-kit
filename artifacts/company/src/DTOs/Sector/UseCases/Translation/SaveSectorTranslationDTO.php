<?php

namespace Ugarit\Artifacts\Company\DTOs\Sector\UseCases\Translation;

use Heritage\DTOs\DTO;

/**
 * DTO used when creating or updating a Sector translation.
 *
 * Extends the base TranslationDTO to integrate with the system's
 * localization workflow and translation handling conventions.
 */
class SaveSectorTranslationDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param int|null $id Existing translation ID (null when creating).
     * @param int|null $sector_id Parent sector reference.
     * @param string $name Localized name value.
     * @param int|null $locale_id Locale identifier of this translation.
     */
    public function __construct(
        public ?int $id = null,
        public ?int $sector_id = null,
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

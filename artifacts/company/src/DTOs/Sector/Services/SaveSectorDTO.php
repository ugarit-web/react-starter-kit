<?php

namespace Ugarit\Artifacts\Company\DTOs\Sector\Services;

use Heritage\DTOs\DTO;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\Translation\SaveSectorTranslationDTO;

/**
 * DTO used when creating or updating a Sector.
 *
 * Carries normalized data from the application layer into the service layer,
 * ensuring type safety and preventing direct dependency on request objects.
 */
class SaveSectorDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param int|null $id Existing sector ID (null when creating).
     * @param SaveSectorTranslationDTO[]|null $translations Localized values grouped per locale.
     * @param string $slug URL-friendly unique identifier.
     * @param bool $active Indicates whether the sector is enabled.
     */
    public function __construct(
        public ?int $id = null,
        public ?array $translations = null,
        public string $slug,
        public bool $active,
    ) {}
}

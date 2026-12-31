<?php

namespace Ugarit\Artifacts\Company\DTOs\Sector\UseCases\Translation;

use Heritage\DTOs\DTO;

/**
 * DTO used when deleting a Sector translation.
 *
 * Carries confirmation data required to safely perform
 * destructive operations within the use case layer.
 */
class DestroySectorTranslationDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param string $name_confirmation User-provided value used to confirm the deletion action.
     */
    public function __construct(
        public string $name_confirmation,
    ) {}
}

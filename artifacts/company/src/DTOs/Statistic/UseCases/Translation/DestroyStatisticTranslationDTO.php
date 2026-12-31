<?php

namespace Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\Translation;

use Heritage\DTOs\DTO;

/**
 * DTO used when deleting a Statistic translation.
 *
 * Carries confirmation data required to safely perform
 * destructive operations within the use case layer.
 */
class DestroyStatisticTranslationDTO extends DTO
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

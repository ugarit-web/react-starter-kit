<?php

namespace Ugarit\Artifacts\Company\DTOs\Statistic\Services;

use Heritage\DTOs\DTO;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\Translation\SaveStatisticTranslationDTO;

/**
 * DTO used when creating or updating a Statistic.
 *
 * Carries normalized data from the application layer into the service layer,
 * ensuring type safety and preventing direct dependency on request objects.
 */
class SaveStatisticDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param int|null $id Existing statistic ID (null when creating).
     * @param SaveStatisticTranslationDTO[]|null $translations Localized values grouped per locale.
     * @param string $slug URL-friendly unique identifier.
     * @param bool $active Indicates whether the statistic is enabled.
     * @param int $no Statistic number.
     */
    public function __construct(
        public ?int $id = null,
        public ?array $translations = null,
        public string $slug,
        public bool $active,
        public int $no,
    ) {}
}

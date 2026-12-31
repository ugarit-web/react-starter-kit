<?php

namespace Ugarit\Artifacts\Company\DTOs\Statistic\UseCases;

use Heritage\DTOs\DTO;

/**
 * DTO used as the input boundary for saving a Statistic.
 *
 * Supports both create and update operations depending on
 * whether an ID is provided.
 */
class SaveStatisticDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param int|null $id Existing statistic ID (null when creating).
     * @param string $slug URL-friendly unique identifier.
     * @param bool $active Indicates whether the statistic is enabled.
     * @param int $no Statistic number.
     */
    public function __construct(
        public ?int $id = null,
        public string $slug,
        public bool $active,
         public int $no,
    ) {}
}

<?php

namespace Ugarit\Artifacts\Company\DTOs\Statistic\UseCases;

use Heritage\DTOs\DTO;

/**
 * DTO representing a single Statistic in read operations.
 *
 * Returned by the show use case as a presentation-friendly
 * projection detached from the domain model.
 */
class ShowStatisticDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param int $id Statistic identifier.
     * @param string $slug URL-friendly unique key.
     * @param string $name Display name of the statistic.
     * @param bool $active Indicates whether the statistic is enabled.
     * @param int $no Statistic number.
     */
    public function __construct(
        public int $id,
        public string $slug,
        public string $name,
        public bool $active,
        public int $no,
    ) {}
}

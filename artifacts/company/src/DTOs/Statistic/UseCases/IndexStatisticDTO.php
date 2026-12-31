<?php

namespace Ugarit\Artifacts\Company\DTOs\Statistic\UseCases;

use Heritage\DTOs\DTO;

/**
 * DTO representing a Statistic in listing/read operations.
 *
 * Acts as a lightweight projection returned by the index use case,
 * exposing only fields required for presentation or tables.
 */
class IndexStatisticDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param int $id Statistic identifier.
     * @param string $slug URL-friendly unique key.
     * @param string $name Display name of the statistic.
     * @param bool $active Indicates whether the statistic is enabled.
     * @param string $created_at Creation timestamp.
     * @param string $updated_at Last modification timestamp.
     */
    public function __construct(
        public int $id,
        public string $slug,
        public string $name,
        public bool $active,
        public string $created_at,
        public string $updated_at,
    ) {}
}

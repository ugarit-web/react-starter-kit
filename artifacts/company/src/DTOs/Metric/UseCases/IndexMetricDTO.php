<?php

namespace Ugarit\Artifacts\Company\DTOs\Metric\UseCases;

use Heritage\DTOs\DTO;

/**
 * DTO representing a Metric in listing/read operations.
 *
 * Acts as a lightweight projection returned by the index use case,
 * exposing only fields required for presentation or tables.
 */
class IndexMetricDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param int $id Metric identifier.
     * @param int|null $metricable_id ID of the owning polymorphic model (optional).
     * @param string|null $metricable_type Class of the owning polymorphic model (optional).
     * @param int $statistic_id ID of the owning Statistic.
     * @param bool $active Indicates whether the metric is enabled.
     * @param string $created_at Creation timestamp.
     * @param string $updated_at Last modification timestamp.
     */
    public function __construct(
        public int $id,
        public ?int $metricable_id,
        public ?string $metricable_type,
        public int $statistic_id,
        public bool $active,
        public string $created_at,
        public string $updated_at,
    ) {}
}

<?php

namespace Ugarit\Artifacts\Company\DTOs\Metric\UseCases;

use Heritage\DTOs\DTO;

/**
 * DTO representing a single Metric in read operations.
 *
 * Returned by the show use case as a presentation-friendly
 * projection detached from the domain model.
 */
class ShowMetricDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param int $id Metric identifier.
     * @param int|null $metricable_id ID of the owning polymorphic model (optional).
     * @param string|null $metricable_type Class of the owning polymorphic model (optional).
     * @param int $statistic_id ID of the owning Statistic.
     * @param bool $active Indicates whether the metric is enabled.
     */
    public function __construct(
        public int $id,
        public ?int $metricable_id = null,
        public ?string $metricable_type = null,
        public int $statistic_id,
        public bool $active,
    ) {}
}

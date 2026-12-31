<?php

namespace Ugarit\Artifacts\Company\DTOs\Metric\UseCases;

use Heritage\DTOs\DTO;

/**
 * DTO used as the input boundary for saving a Metric.
 *
 * Supports both create and update operations depending on
 * whether an ID is provided.
 */
class SaveMetricDTO extends DTO
{
    /**
     * Create a new DTO instance.
     *
     * @param int|null $id Existing metric ID (null when creating).
     * @param int|null $metricable_id ID of the owning polymorphic model (optional).
     * @param string|null $metricable_type Class of the owning polymorphic model (optional).
     * @param int $statistic_id ID of the owning Statistic.
     * @param bool $active Indicates whether the metric is enabled.
     */
    public function __construct(
        public ?int $id = null,
        public ?int $metricable_id = null,
        public ?string $metricable_type = null,
        public int $statistic_id,
        public bool $active,
    ) {}
}

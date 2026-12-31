<?php

namespace Ugarit\Artifacts\Company\DTOs\Metric\Services;

use Heritage\DTOs\DTO;

/**
 * DTO used when creating or updating a Metric.
 *
 * Carries normalized data from the application layer into the service layer,
 * ensuring type safety and preventing direct dependency on request objects.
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

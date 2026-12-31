<?php

namespace Ugarit\Artifacts\Company\Responses\Metric\UseCases;

use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricCollection;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricDetailsResource;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricResource;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Metric\UseCases\ShowMetricResult;
use Ugarit\Artifacts\Company\Responses\Metric\MetricResponse;

/**
 * Response wrapper for the ShowMetric use case.
 *
 * Extends the base Metric response context and injects
 * entity-specific context (e.g., metric name) when available.
 */
readonly class ShowMetricResponse extends MetricResponse
{
    /**
     * Create a new response instance.
     *
     * @param ShowMetricResult $result Operation outcome.
     * @param MetricResource|MetricDetailsResource|MetricCollection|null $data Optional payload.
     */
    public function __construct(
        ShowMetricResult $result,
        MetricResource|MetricDetailsResource|MetricCollection|null $data = null
    ) {
        // Operation-specific context (used in localized messages).
        $context = [
            'entity' => $data?->resource?->name,
        ];

        parent::__construct($result, $data, $context);
    }

    /**
     * Map results to follow-up UI actions.
     *
     * @return array<int, Action>
     */
    protected function actionMap(): array
    {
        return match ($this->result) {
            default => [],
        };
    }
}

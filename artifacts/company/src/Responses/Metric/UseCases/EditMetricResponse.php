<?php

namespace Ugarit\Artifacts\Company\Responses\Metric\UseCases;

use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricCollection;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricDetailsResource;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricResource;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticCollection;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Metric\UseCases\EditMetricResult;
use Ugarit\Artifacts\Company\Responses\Metric\MetricResponse;

/**
 * Response wrapper for the EditMetric use case.
 *
 * Extends the base Metric response context and injects
 * entity-specific context (e.g., metric name) when available.
 */
readonly class EditMetricResponse extends MetricResponse
{
    /**
     * Create a new response instance.
     *
     * @param EditMetricResult $result Operation outcome.
     * @param MetricResource|MetricDetailsResource|MetricCollection|null $data Optional payload.
     * @param StatisticCollection|null $statistics Lookup list of statistics for UI context.
     */
    public function __construct(
        EditMetricResult $result,
        MetricResource|MetricDetailsResource|MetricCollection|null $data = null,
        public StatisticCollection|null $statistics = null,
    ) {
        // Operation-specific context (used in localized messages).
        $context = [
            'entity' => $data?->resource?->statistic_id,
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

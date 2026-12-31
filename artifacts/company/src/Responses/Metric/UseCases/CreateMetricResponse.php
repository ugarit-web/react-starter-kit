<?php

namespace Ugarit\Artifacts\Company\Responses\Metric\UseCases;

use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricCollection;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricDetailsResource;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricResource;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticCollection;
use Ugarit\Artifacts\Company\Enums\Metric\UseCases\CreateMetricResult;
use Ugarit\Artifacts\Company\Responses\Metric\MetricResponse;

/**
 * Response wrapper for the CreateMetrics use case.
 *
 * Provides a typed result and optional payload while extending
 * the shared Metric response context.
 */
readonly class CreateMetricResponse extends MetricResponse
{
    /**
     * Create a new response instance.
     *
     * @param CreateMetricResult $result Operation outcome.
     * @param MetricResource|MetricDetailsResource|MetricCollection|null $data Optional payload.
     * @param StatisticCollection|null $statistics Lookup list of statistics for UI context.
     */
    public function __construct(
        CreateMetricResult $result,
        MetricResource|MetricDetailsResource|MetricCollection|null $data = null,
        public StatisticCollection|null $statistics = null,
    ) {
        parent::__construct($result, $data);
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

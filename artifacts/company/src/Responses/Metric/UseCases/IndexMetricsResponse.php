<?php

namespace Ugarit\Artifacts\Company\Responses\Metric\UseCases;

use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricCollection;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricDetailsResource;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricResource;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticCollection;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Metric\UseCases\IndexMetricsResult;
use Ugarit\Artifacts\Company\Responses\Metric\MetricResponse;

/**
 * Response wrapper for the IndexMetrics use case.
 *
 * Provides a typed result and optional listing payload while
 * extending the shared Metric response context.
 */
readonly class IndexMetricsResponse extends MetricResponse
{
    /**
     * Create a new response instance.
     *
     * @param IndexMetricsResult $result Operation outcome.
     * @param MetricResource|MetricDetailsResource|MetricCollection|null $data Optional payload.
     * @param StatisticCollection|null $statistics Lookup list of statistics for UI context.
     */
    public function __construct(
        IndexMetricsResult $result,
        MetricResource|MetricDetailsResource|MetricCollection|null $data = null,
        public StatisticCollection|null $statistics = null,
    ) {
        parent::__construct($result, $data);
    }

    /**
     * Map results to follow-up UI actions.
     *
     * @return Action[]
     */
    protected function actionMap(): array
    {
        return match ($this->result) {
            default => [],
        };
    }
}

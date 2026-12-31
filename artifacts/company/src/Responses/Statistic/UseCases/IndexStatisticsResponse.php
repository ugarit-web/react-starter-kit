<?php

namespace Ugarit\Artifacts\Company\Responses\Statistic\UseCases;

use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticCollection;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticDetailsResource;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticResource;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Statistic\UseCases\IndexStatisticsResult;
use Ugarit\Artifacts\Company\Responses\Statistic\StatisticResponse;

/**
 * Response wrapper for the IndexStatistics use case.
 *
 * Provides a typed result and optional listing payload while
 * extending the shared Statistic response context.
 */
readonly class IndexStatisticsResponse extends StatisticResponse
{
    /**
     * Create a new response instance.
     *
     * @param IndexStatisticsResult $result Operation outcome.
     * @param StatisticResource|StatisticDetailsResource|StatisticCollection|null $data Optional payload.
     */
    public function __construct(
        IndexStatisticsResult $result,
        StatisticResource|StatisticDetailsResource|StatisticCollection|null $data = null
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

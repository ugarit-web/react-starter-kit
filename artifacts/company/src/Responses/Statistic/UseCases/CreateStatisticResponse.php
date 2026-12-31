<?php

namespace Ugarit\Artifacts\Company\Responses\Statistic\UseCases;

use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticCollection;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticDetailsResource;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticResource;
use Ugarit\Artifacts\Company\Enums\Statistic\UseCases\CreateStatisticResult;
use Ugarit\Artifacts\Company\Responses\Statistic\StatisticResponse;

/**
 * Response wrapper for the CreateStatistics use case.
 *
 * Provides a typed result and optional payload while extending
 * the shared Statistic response context.
 */
readonly class CreateStatisticResponse extends StatisticResponse
{
    /**
     * Create a new response instance.
     *
     * @param CreateStatisticResult $result Operation outcome.
     * @param StatisticResource|StatisticDetailsResource|StatisticCollection|null $data Optional payload.
     */
    public function __construct(
        CreateStatisticResult $result,
        StatisticResource|StatisticDetailsResource|StatisticCollection|null $data = null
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

<?php

namespace Ugarit\Artifacts\Company\Responses\Statistic\UseCases;

use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticCollection;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticDetailsResource;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticResource;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Statistic\UseCases\DestroyStatisticResult;
use Ugarit\Artifacts\Company\Responses\Statistic\StatisticResponse;

/**
 * Response wrapper for the DestroyStatistic use case.
 *
 * Provides a typed result and optional payload while extending
 * the shared Statistic response context.
 */
readonly class DestroyStatisticResponse extends StatisticResponse
{
    /**
     * Create a new response instance.
     *
     * @param DestroyStatisticResult $result Operation outcome.
     * @param StatisticResource|StatisticDetailsResource|StatisticCollection|null $data Optional payload.
     */
    public function __construct(
        DestroyStatisticResult $result,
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

<?php

namespace Ugarit\Artifacts\Company\Responses\Statistic\UseCases;

use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticCollection;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticDetailsResource;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticResource;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Statistic\UseCases\ShowStatisticResult;
use Ugarit\Artifacts\Company\Responses\Statistic\StatisticResponse;

/**
 * Response wrapper for the ShowStatistic use case.
 *
 * Extends the base Statistic response context and injects
 * entity-specific context (e.g., statistic name) when available.
 */
readonly class ShowStatisticResponse extends StatisticResponse
{
    /**
     * Create a new response instance.
     *
     * @param ShowStatisticResult $result Operation outcome.
     * @param StatisticResource|StatisticDetailsResource|StatisticCollection|null $data Optional payload.
     */
    public function __construct(
        ShowStatisticResult $result,
        StatisticResource|StatisticDetailsResource|StatisticCollection|null $data = null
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

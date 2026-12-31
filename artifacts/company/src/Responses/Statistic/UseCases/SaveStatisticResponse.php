<?php

namespace Ugarit\Artifacts\Company\Responses\Statistic\UseCases;

use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticCollection;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticDetailsResource;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticResource;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Statistic\UseCases\SaveStatisticResult;
use Ugarit\Artifacts\Company\Responses\Statistic\StatisticResponse;

/**
 * Response wrapper for the SaveStatistic use case.
 *
 * Extends the base Statistic response context and defines
 * result-driven UI actions (e.g., redirect to the show page on success).
 */
readonly class SaveStatisticResponse extends StatisticResponse
{
    /**
     * Create a new response instance.
     *
     * @param SaveStatisticResult $result Operation outcome.
     * @param StatisticResource|StatisticDetailsResource|StatisticCollection|null $data Optional payload.
     */
    public function __construct(
        SaveStatisticResult $result,
        StatisticResource|StatisticDetailsResource|StatisticCollection|null $data = null
    ) {
        // Operation-specific context (used in localized messages).
        $context = [
            'entity' => $data?->resource?->slug,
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
            SaveStatisticResult::SUCCESS => [
                Action::redirect(
                    route('statistic.show', $this->data?->resource->id),
                    __('actions.view')
                ),
            ],
            default => [],
        };
    }
}

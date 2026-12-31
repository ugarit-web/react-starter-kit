<?php

namespace Ugarit\Artifacts\Company\Responses\Statistic\Services;

use Heritage\Http\Resources\Json\JsonResource;
use Heritage\Http\Resources\Json\ResourceCollection;
use Heritage\Support\Collection;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Statistic\Services\SaveStatisticResult;
use Ugarit\Artifacts\Company\Responses\Statistic\StatisticResponse;

/**
 * Response wrapper for the SaveStatistic service operation.
 *
 * Enriches the base Statistic response context and defines
 * result-driven UI actions (e.g., redirect to the show page on success).
 */
readonly class SaveStatisticResponse extends StatisticResponse
{
    /**
     * Create a new response instance.
     *
     * @param SaveStatisticResult $result Operation outcome.
     * @param JsonResource|ResourceCollection|Collection|null $data Response payload.
     */
    public function __construct(
        SaveStatisticResult $result,
        JsonResource|ResourceCollection|Collection|null $data,
    ) {
        // Build operation-specific context locally (do not persist as a property).
        $context = [
            'entity' => $data?->resource?->slug,
        ];

        parent::__construct($result, $data, $context);
    }

    /**
     * Map results to follow-up actions returned to the presentation layer.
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

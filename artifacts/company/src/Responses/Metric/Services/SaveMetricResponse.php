<?php

namespace Ugarit\Artifacts\Company\Responses\Metric\Services;

use Heritage\Http\Resources\Json\JsonResource;
use Heritage\Http\Resources\Json\ResourceCollection;
use Heritage\Support\Collection;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Metric\Services\SaveMetricResult;
use Ugarit\Artifacts\Company\Responses\Metric\MetricResponse;

/**
 * Response wrapper for the SaveMetric service operation.
 *
 * Enriches the base Metric response context and defines
 * result-driven UI actions (e.g., redirect to the show page on success).
 */
readonly class SaveMetricResponse extends MetricResponse
{
    /**
     * Create a new response instance.
     *
     * @param SaveMetricResult $result Operation outcome.
     * @param JsonResource|ResourceCollection|Collection|null $data Response payload.
     */
    public function __construct(
        SaveMetricResult $result,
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
            SaveMetricResult::SUCCESS => [
                Action::redirect(
                    route('metric.show', $this->data?->resource->id),
                    __('actions.view')
                ),
            ],
            default => [],
        };
    }
}

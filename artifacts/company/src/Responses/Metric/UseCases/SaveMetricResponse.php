<?php

namespace Ugarit\Artifacts\Company\Responses\Metric\UseCases;

use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricCollection;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricDetailsResource;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricResource;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Metric\UseCases\SaveMetricResult;
use Ugarit\Artifacts\Company\Responses\Metric\MetricResponse;

/**
 * Response wrapper for the SaveMetric use case.
 *
 * Extends the base Metric response context and defines
 * result-driven UI actions (e.g., redirect to the show page on success).
 */
readonly class SaveMetricResponse extends MetricResponse
{
    /**
     * Create a new response instance.
     *
     * @param SaveMetricResult $result Operation outcome.
     * @param MetricResource|MetricDetailsResource|MetricCollection|null $data Optional payload.
     */
    public function __construct(
        SaveMetricResult $result,
        MetricResource|MetricDetailsResource|MetricCollection|null $data = null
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

<?php

namespace Ugarit\Artifacts\Company\Responses\Metric\UseCases;

use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricCollection;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricDetailsResource;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricResource;
use Heritage\Actions\Action;
use Ugarit\Artifacts\Company\Enums\Metric\UseCases\DestroyMetricResult;
use Ugarit\Artifacts\Company\Responses\Metric\MetricResponse;

/**
 * Response wrapper for the DestroyMetric use case.
 *
 * Provides a typed result and optional payload while extending
 * the shared Metric response context.
 */
readonly class DestroyMetricResponse extends MetricResponse
{
    /**
     * Create a new response instance.
     *
     * @param DestroyMetricResult $result Operation outcome.
     * @param MetricResource|MetricDetailsResource|MetricCollection|null $data Optional payload.
     */
    public function __construct(
        DestroyMetricResult $result,
        MetricResource|MetricDetailsResource|MetricCollection|null $data = null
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

<?php

namespace Ugarit\Artifacts\Company\Services\Metric\UseCases;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Metric\MetricRepositoryInterface;
use Ugarit\Artifacts\Company\Contracts\Repositories\Statistic\StatisticRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Metric\UseCases\EditMetricDTO;
use Ugarit\Artifacts\Company\Enums\Metric\UseCases\EditMetricResult;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricDetailsResource;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticCollection;
use Ugarit\Artifacts\Company\Responses\Metric\UseCases\EditMetricResponse;

/**
 * Prepares the Metric edit workflow by loading the target model and required relations.
 *
 * Business role:
 * - Validates the DTO boundary for the "edit" operation.
 * - Ensures a target Metric model exists (typically resolved before reaching this UseCase).
 * - Loads required relations (translations) and returns a UI-ready resource.
 *
 * Flow:
 * EditMetricDTO (validated input boundary with a model) →
 * model existence check →
 * eager-load relations (translations) →
 * MetricDetailsResource (presentation projection) →
 * EditMetricsResponse (result and resource).
 *
 * Notes:
 * - This UseCase is read-only (no persistence).
 * - Any edit authorization checks can be enforced here (or earlier in the request layer).
 */
class EditMetricUseCase extends UseCase
{
    /**
     * Binds this UseCase to the MetricRepositoryInterface.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: depend on repository interface rather than a concrete implementation.
        $this->setRepository(MetricRepositoryInterface::class);
    }

    /**
     * Executes the edit preparation logic.
     *
     * Input contract:
     * - Accepts null or EditMetricDTO only.
     * - Any other DTO type returns FAILED_INVALID_DTO.
     *
     * Outcome:
     * - SUCCESS returns a MetricDetailsResource for UI rendering.
     * - FAILED_INVALID_MODEL if the target model is missing.
     *
     * @param DTO|null $data
     * @return Response
     */
    public function handle(?DTO $data): Outcome
    {
        /**
         * STEP 1 — Enforce DTO boundary.
         * The edit workflow expects an EditMetricDTO carrying the target model context.
         */
        if ($data !== null && !$data instanceof EditMetricDTO) {
            return new EditMetricResponse(EditMetricResult::FAILED_INVALID_DTO);
        }

        try {
            /**
             * STEP 2 — Retrieve the target model.
             * The model is expected to be provided via the DTO boundary (e.g., route-model binding).
             */
            $metric = $data->getModel();

            /**
             * STEP 3 — Guard clause: edit requires an existing persisted model.
             * If missing, we cannot prepare the edit payload.
             */
            if (!$metric) {
                return new EditMetricResponse(EditMetricResult::FAILED_INVALID_MODEL);
            }



            /**
             * STEP 4 — Map model to presentation projection.
             * Resource isolates the UI from direct Eloquent exposure and shapes the response payload.
             */
            $resource   = MetricDetailsResource::make($metric);
            $statistics = new StatisticCollection($this->factory->make(StatisticRepositoryInterface::class)->all());

            /**
             * STEP 5 — Return typed success response with the prepared edit payload.
             */
            return new EditMetricResponse(
                EditMetricResult::SUCCESS,
                $resource,
                $statistics,
            );

        } catch (Exception) {

            /**
             * STEP 7 — Failure fallback.
             * Any unexpected exception is mapped to a generic failure result without leaking details.
             */
            return new EditMetricResponse(EditMetricResult::FAILED);
        }
    }
}

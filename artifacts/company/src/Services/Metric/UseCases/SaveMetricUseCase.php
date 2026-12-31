<?php

namespace Ugarit\Artifacts\Company\Services\Metric\UseCases;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Metric\MetricRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Metric\UseCases\SaveMetricDTO;
use Ugarit\Artifacts\Company\Enums\Metric\UseCases\SaveMetricResult;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricResource;
use Ugarit\Artifacts\Company\Responses\Metric\UseCases\SaveMetricResponse;

/**
 * Creates or updates a Metric model.
 *
 * Business role:
 * - Persists the Metric core entity (create/update) via MetricRepositoryInterface.
 * - Treats the incoming SaveMetricDTO as the validated boundary for the save request.
 * - Returns a presentation-ready Resource projection for UI/API consumption.
 *
 * Flow:
 * SaveMetricDTO (validated input boundary) →
 * repository->save() (returns DTO) →
 * MetricResource (presentation projection) →
 * SaveMetricResponse (result + resource).
 *
 * Notes:
 * - Translation synchronization is intentionally out of scope here and belongs to an orchestrating Service.
 * - Any Metric-specific business rules (beyond pure persistence) should be enforced here if needed.
 */
class SaveMetricUseCase extends UseCase
{
    /**
     * Binds this UseCase to the MetricRepositoryInterface.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: UseCase depends on repository interface rather than a concrete implementation.
        $this->setRepository(MetricRepositoryInterface::class);
    }

    /**
     * Executes the Metric save workflow.
     *
     * Input contract:
     * - Expects SaveMetricDTO; otherwise returns FAILED_INVALID_DTO.
     *
     * Outcome:
     * - SUCCESS returns a MetricResource containing the saved entity snapshot.
     * - FAILED represents unexpected runtime or persistence exceptions.
     *
     * @param ?DTO $data
     * @return Response
     */
    public function handle(?DTO $data): Outcome
    {
        /**
         * STEP 1 — Enforce DTO boundary.
         * Only SaveMetricDTO is accepted for create/update operations.
         */
        if (!$data instanceof SaveMetricDTO) {
            return new SaveMetricResponse(SaveMetricResult::FAILED_INVALID_DTO);
        }

        try {
            /**
             * STEP 2 — Persist entity via repository.
             * Repository encapsulates persistence and returns a DTO representation of the saved entity.
             * This keeps the UseCase decoupled from Eloquent models.
             */
            $savedMetricDTO = $this->repository->save($data);

            /**
             * STEP 3 — Map DTO to presentation projection.
             * Resource shapes the payload for UI/API and prevents leaking persistence internals.
             */
            $resource = MetricResource::make($savedMetricDTO);

            /**
             * STEP 4 — Return typed success response with the prepared payload.
             */
            return new SaveMetricResponse(
                SaveMetricResult::SUCCESS,
                $resource
            );
        } catch (Exception) {

            /**
             * STEP 5 — Failure fallback.
             * Any unexpected exception is mapped to a generic failure result (no exception details leaked).
             */
            return new SaveMetricResponse(SaveMetricResult::FAILED);
        }
    }
}

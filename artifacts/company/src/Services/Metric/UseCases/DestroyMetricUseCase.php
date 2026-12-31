<?php

namespace Ugarit\Artifacts\Company\Services\Metric\UseCases;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Metric\MetricRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Metric\UseCases\DestroyMetricDTO;
use Ugarit\Artifacts\Company\Enums\Metric\UseCases\DestroyMetricResult;
use Ugarit\Artifacts\Company\Responses\Metric\UseCases\DestroyMetricResponse;

/**
 * Deletes a Metric model.
 *
 * Business role:
 * - Performs a destructive operation (delete) through the MetricRepositoryInterface.
 * - Treats the incoming DTO as the validated boundary for the delete request.
 *
 * Flow:
 * DestroyMetricDTO (validated input boundary) →
 * repository->destroy() →
 * DestroyMetricResponse (result).
 *
 * Notes:
 * - This UseCase delegates the actual persistence operation to the repository.
 * - Any domain-specific delete constraints should be enforced here if needed.
 */
class DestroyMetricUseCase extends UseCase
{
    /**
     * Bind this UseCase to the Metric repository contract.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: depend on interface instead of concrete repository.
        $this->setRepository(MetricRepositoryInterface::class);
    }

    /**
     * Execute the Metric deletion workflow.
     */
    public function handle(?DTO $data): Outcome
    {
        /**
         * STEP 1 — Enforce DTO boundary.
         * Only DestroyMetricDTO is a valid input for this destructive operation.
         */
        if (!$data instanceof DestroyMetricDTO) {
            return new DestroyMetricResponse(DestroyMetricResult::FAILED_INVALID_DTO);
        }

        try {
            /**
             * STEP 2 — Execute delete via repository.
             * Repository handles persistence; UseCase defines the application action.
             */
            $this->repository->destroy($data);

            /**
             * STEP 3 — Success outcome.
             * Return a typed response indicating the delete operation completed.
             */
            return new DestroyMetricResponse(DestroyMetricResult::SUCCESS);

        } catch (Exception) {

            /**
             * STEP 5 — Failure fallback.
             * Any unexpected persistence error is mapped to a generic failure result.
             */
            return new DestroyMetricResponse(DestroyMetricResult::FAILED);
        }
    }
}

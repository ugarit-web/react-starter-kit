<?php

namespace Ugarit\Artifacts\Company\Services\Statistic\UseCases;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Statistic\StatisticRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\DestroyStatisticDTO;
use Ugarit\Artifacts\Company\Enums\Statistic\UseCases\DestroyStatisticResult;
use Ugarit\Artifacts\Company\Responses\Statistic\UseCases\DestroyStatisticResponse;

/**
 * Deletes a Statistic model.
 *
 * Business role:
 * - Performs a destructive operation (delete) through the StatisticRepositoryInterface.
 * - Treats the incoming DTO as the validated boundary for the delete request.
 *
 * Flow:
 * DestroyStatisticDTO (validated input boundary) →
 * repository->destroy() →
 * DestroyStatisticResponse (result).
 *
 * Notes:
 * - This UseCase delegates the actual persistence operation to the repository.
 * - Any domain-specific delete constraints should be enforced here if needed.
 */
class DestroyStatisticUseCase extends UseCase
{
    /**
     * Bind this UseCase to the Statistic repository contract.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: depend on interface instead of concrete repository.
        $this->setRepository(StatisticRepositoryInterface::class);
    }

    /**
     * Execute the Statistic deletion workflow.
     */
    public function handle(?DTO $data): Outcome
    {
        /**
         * STEP 1 — Enforce DTO boundary.
         * Only DestroyStatisticDTO is a valid input for this destructive operation.
         */
        if (!$data instanceof DestroyStatisticDTO) {
            return new DestroyStatisticResponse(DestroyStatisticResult::FAILED_INVALID_DTO);
        }

        try {
            /**
             * STEP 2 — Confirmation safety check.
             * The delete request must include a slug_confirmation that matches the persisted translation name.
             * This pattern reduces accidental destructive operations in the UI.
             */
            if ($data->slug_confirmation !== $data->getModel()->slug) {
                return new DestroyStatisticResponse(DestroyStatisticResult::FAILED_SLUG_MISMATCH);
            }

            /**
             * STEP 3 — Execute delete via repository.
             * Repository handles persistence; UseCase defines the application action.
             */
            $this->repository->destroy($data);

            /**
             * STEP 4 — Success outcome.
             * Return a typed response indicating the delete operation completed.
             */
            return new DestroyStatisticResponse(DestroyStatisticResult::SUCCESS);

        } catch (Exception) {

            /**
             * STEP 5 — Failure fallback.
             * Any unexpected persistence error is mapped to a generic failure result.
             */
            return new DestroyStatisticResponse(DestroyStatisticResult::FAILED);
        }
    }
}

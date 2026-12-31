<?php

namespace Ugarit\Artifacts\Company\Services\Sector\UseCases;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Sector\SectorRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\DestroySectorDTO;
use Ugarit\Artifacts\Company\Enums\Sector\UseCases\DestroySectorResult;
use Ugarit\Artifacts\Company\Responses\Sector\UseCases\DestroySectorResponse;

/**
 * Deletes a Sector model.
 *
 * Business role:
 * - Performs a destructive operation (delete) through the SectorRepositoryInterface.
 * - Treats the incoming DTO as the validated boundary for the delete request.
 *
 * Flow:
 * DestroySectorDTO (validated input boundary) →
 * repository->destroy() →
 * DestroySectorResponse (result).
 *
 * Notes:
 * - This UseCase delegates the actual persistence operation to the repository.
 * - Any domain-specific delete constraints should be enforced here if needed.
 */
class DestroySectorUseCase extends UseCase
{
    /**
     * Bind this UseCase to the Sector repository contract.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: depend on interface instead of concrete repository.
        $this->setRepository(SectorRepositoryInterface::class);
    }

    /**
     * Execute the Sector deletion workflow.
     */
    public function handle(?DTO $data): Outcome
    {
        /**
         * STEP 1 — Enforce DTO boundary.
         * Only DestroySectorDTO is a valid input for this destructive operation.
         */
        if (!$data instanceof DestroySectorDTO) {
            return new DestroySectorResponse(
                DestroySectorResult::FAILED_INVALID_DTO,
                null
            );
        }

        try {
            /**
             * STEP 2 — Confirmation safety check.
             * The delete request must include a slug_confirmation that matches the persisted translation name.
             * This pattern reduces accidental destructive operations in the UI.
             */
            if ($data->slug_confirmation !== $data->getModel()->slug) {
                return new DestroySectorResponse(
                    DestroySectorResult::FAILED_SLUG_MISMATCH,
                    null
                );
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
            return new DestroySectorResponse(
                DestroySectorResult::SUCCESS,
                null
            );

        } catch (Exception) {

            /**
             * STEP 5 — Failure fallback.
             * Any unexpected persistence error is mapped to a generic failure result.
             */
            return new DestroySectorResponse(
                DestroySectorResult::FAILED,
                null
            );
        }
    }
}

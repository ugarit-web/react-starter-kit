<?php

namespace Ugarit\Artifacts\Company\Services\Sector\UseCases;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Sector\SectorRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\SaveSectorDTO;
use Ugarit\Artifacts\Company\Enums\Sector\UseCases\SaveSectorResult;
use Ugarit\Artifacts\Company\Http\Resources\Sector\SectorResource;
use Ugarit\Artifacts\Company\Responses\Sector\UseCases\SaveSectorResponse;

/**
 * Creates or updates a Sector model.
 *
 * Business role:
 * - Persists the Sector core entity (create/update) via SectorRepositoryInterface.
 * - Treats the incoming SaveSectorDTO as the validated boundary for the save request.
 * - Returns a presentation-ready Resource projection for UI/API consumption.
 *
 * Flow:
 * SaveSectorDTO (validated input boundary) →
 * repository->save() (returns DTO) →
 * SectorResource (presentation projection) →
 * SaveSectorResponse (result + resource).
 *
 * Notes:
 * - Translation synchronization is intentionally out of scope here and belongs to an orchestrating Service.
 * - Any Sector-specific business rules (beyond pure persistence) should be enforced here if needed.
 */
class SaveSectorUseCase extends UseCase
{
    /**
     * Binds this UseCase to the SectorRepositoryInterface.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: UseCase depends on repository interface rather than a concrete implementation.
        $this->setRepository(SectorRepositoryInterface::class);
    }

    /**
     * Executes the Sector save workflow.
     *
     * Input contract:
     * - Expects SaveSectorDTO; otherwise returns FAILED_INVALID_DTO.
     *
     * Outcome:
     * - SUCCESS returns a SectorResource containing the saved entity snapshot.
     * - FAILED represents unexpected runtime or persistence exceptions.
     *
     * @param ?DTO $data
     * @return Response
     */
    public function handle(?DTO $data): Outcome
    {
        /**
         * STEP 1 — Enforce DTO boundary.
         * Only SaveSectorDTO is accepted for create/update operations.
         */
        if (!$data instanceof SaveSectorDTO) {
            return new SaveSectorResponse(
                SaveSectorResult::FAILED_INVALID_DTO,
                null
            );
        }

        try {
            /**
             * STEP 2 — Persist entity via repository.
             * Repository encapsulates persistence and returns a DTO representation of the saved entity.
             * This keeps the UseCase decoupled from Eloquent models.
             */
            $savedSectorDTO = $this->repository->save($data);

            /**
             * STEP 3 — Map DTO to presentation projection.
             * Resource shapes the payload for UI/API and prevents leaking persistence internals.
             */
            $resource = SectorResource::make($savedSectorDTO);

            /**
             * STEP 4 — Return typed success response with the prepared payload.
             */
            return new SaveSectorResponse(
                SaveSectorResult::SUCCESS,
                $resource
            );
        } catch (Exception) {

            /**
             * STEP 5 — Failure fallback.
             * Any unexpected exception is mapped to a generic failure result (no exception details leaked).
             */
            return new SaveSectorResponse(
                SaveSectorResult::FAILED,
                null
            );
        }
    }
}

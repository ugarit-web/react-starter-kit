<?php

namespace Ugarit\Artifacts\Company\Services\Sector\UseCases\Translation;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Sector\SectorTranslationRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\Translation\SaveSectorTranslationDTO;
use Ugarit\Artifacts\Company\Enums\Sector\UseCases\Translation\SaveSectorTranslationResult;
use Ugarit\Artifacts\Company\Http\Resources\Sector\Translation\SectorTranslationResource;
use Ugarit\Artifacts\Company\Responses\Sector\UseCases\Translation\SaveSectorTranslationResponse;

/**
 * Creates or updates a SectorTranslation model.
 *
 * Business role:
 * - Persists a single translation row for a Sector (create/update) via the repository.
 * - Returns a presentation-ready Resource for UI consumption.
 *
 * Flow:
 * SaveSectorTranslationDTO (validated input boundary) →
 * repository->save() (returns DTO) →
 * SectorTranslationResource (presentation projection) →
 * SaveSectorTranslationResponse (result + resource).
 *
 * Notes:
 * - This UseCase does not interpret locale rules; it persists the provided translation payload as-is.
 * - Any higher-level translation synchronization (create/update/delete across locales) belongs to an orchestrating Service.
 */
class SaveSectorTranslationUseCase extends UseCase
{
    /**
     * Bind this UseCase to the SectorTranslation repository contract.
     * This keeps persistence behind an abstraction and allows swapping implementations.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: UseCase depends on interface, not concrete repository.
        $this->setRepository(SectorTranslationRepositoryInterface::class);
    }

    /**
     * Persist a translation row and return a UI-ready projection.
     *
     * @param ?DTO $data
     * @return Response
     */
    public function handle(?DTO $data): Outcome
    {
        // Guard clause: enforce the DTO boundary for this UseCase.
        if (!$data instanceof SaveSectorTranslationDTO) {
            return new SaveSectorTranslationResponse(
                SaveSectorTranslationResult::FAILED_INVALID_DTO,
                null
            );
        }

        try {
            /**
             * STEP 1 — Persist translation through repository.
             * Repository returns a DTO representation of the saved entity,
             * keeping the UseCase decoupled from Eloquent models.
             */
            $savedSectorTranslationDTO = $this->repository->save($data);

            /**
             * STEP 2 — Convert DTO into a Resource projection.
             * Resource isolates the presentation layer from the persistence layer
             * and prepares the data for API/UI consumption.
             */
            $resource = SectorTranslationResource::make($savedSectorTranslationDTO);

            /**
             * STEP 3 — Return a typed success response.
             * Response encapsulates:
             * - operation result enum
             * - presentation payload
             */
            return new SaveSectorTranslationResponse(
                SaveSectorTranslationResult::SUCCESS,
                $resource
            );

        } catch (Exception) {

            /**
             * Fallback path:
             * Any unexpected exception is mapped to a generic failure result.
             * We intentionally do not leak exception details to the response layer.
             */
            return new SaveSectorTranslationResponse(
                SaveSectorTranslationResult::FAILED,
                null
            );
        }
    }
}

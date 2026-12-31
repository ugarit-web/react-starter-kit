<?php

namespace Ugarit\Artifacts\Company\Services\Sector\UseCases;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Sector\SectorRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\EditSectorDTO;
use Ugarit\Artifacts\Company\Enums\Sector\UseCases\EditSectorResult;
use Ugarit\Artifacts\Company\Http\Resources\Sector\SectorDetailsResource;
use Ugarit\Artifacts\Company\Responses\Sector\UseCases\EditSectorResponse;

/**
 * Prepares the Sector edit workflow by loading the target model and required relations.
 *
 * Business role:
 * - Validates the DTO boundary for the "edit" operation.
 * - Ensures a target Sector model exists (typically resolved before reaching this UseCase).
 * - Loads required relations (translations) and returns a UI-ready resource.
 *
 * Flow:
 * EditSectorDTO (validated input boundary with a model) →
 * model existence check →
 * eager-load relations (translations) →
 * SectorDetailsResource (presentation projection) →
 * EditSectorsResponse (result and resource).
 *
 * Notes:
 * - This UseCase is read-only (no persistence).
 * - Any edit authorization checks can be enforced here (or earlier in the request layer).
 */
class EditSectorUseCase extends UseCase
{
    /**
     * Binds this UseCase to the SectorRepositoryInterface.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: depend on repository interface rather than a concrete implementation.
        $this->setRepository(SectorRepositoryInterface::class);
    }

    /**
     * Executes the edit preparation logic.
     *
     * Input contract:
     * - Accepts null or EditSectorDTO only.
     * - Any other DTO type returns FAILED_INVALID_DTO.
     *
     * Outcome:
     * - SUCCESS returns a SectorDetailsResource for UI rendering.
     * - FAILED_INVALID_MODEL if the target model is missing.
     *
     * @param DTO|null $data
     * @return Response
     */
    public function handle(?DTO $data): Outcome
    {
        /**
         * STEP 1 — Enforce DTO boundary.
         * The edit workflow expects an EditSectorDTO carrying the target model context.
         */
        if ($data !== null && !$data instanceof EditSectorDTO) {
            return new EditSectorResponse(
                EditSectorResult::FAILED_INVALID_DTO,
                null
            );
        }

        try {
            /**
             * STEP 2 — Retrieve the target model.
             * The model is expected to be provided via the DTO boundary (e.g., route-model binding).
             */
            $sector = $data->getModel();

            /**
             * STEP 3 — Guard clause: edit requires an existing persisted model.
             * If missing, we cannot prepare the edit payload.
             */
            if (!$sector) {
                return new EditSectorResponse(
                    EditSectorResult::FAILED_INVALID_MODEL,
                    null
                );
            }

            /**
             * STEP 4 — Eager-load required relations.
             * Loading translations here avoids lazy-loading during serialization
             * and ensures consistent UI payload composition.
             */
            $sector->load('translations');

            /**
             * STEP 5 — Map model to presentation projection.
             * Resource isolates the UI from direct Eloquent exposure and shapes the response payload.
             */
            $resource = SectorDetailsResource::make($sector);

            /**
             * STEP 6 — Return typed success response with the prepared edit payload.
             */
            return new EditSectorResponse(
                EditSectorResult::SUCCESS,
                $resource
            );

        } catch (Exception) {

            /**
             * STEP 7 — Failure fallback.
             * Any unexpected exception is mapped to a generic failure result without leaking details.
             */
            return new EditSectorResponse(
                EditSectorResult::FAILED,
                null
            );
        }
    }
}

<?php

namespace Ugarit\Artifacts\Company\Services\Sector\UseCases;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Sector\SectorRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\ShowSectorDTO;
use Ugarit\Artifacts\Company\Enums\Sector\UseCases\ShowSectorResult;
use Ugarit\Artifacts\Company\Http\Resources\Sector\SectorDetailsResource;
use Ugarit\Artifacts\Company\Responses\Sector\UseCases\ShowSectorResponse;

/**
 * Prepares the Sector show/details workflow by loading the target model and required relations.
 *
 * Business role:
 * - Validates the DTO boundary for the "show" operation.
 * - Ensures a target Sector model exists (typically resolved before reaching this UseCase).
 * - Loads required relations (translations) and returns a UI-ready details resource.
 *
 * Flow:
 * ShowSectorDTO (validated input boundary with a model) →
 * model existence check →
 * eager-load relations (translations) →
 * SectorDetailsResource (presentation projection) →
 * ShowSectorResponse (result and resource).
 *
 * Notes:
 * - This UseCase is read-only (no persistence).
 * - Any authorization checks for viewing can be enforced here (or earlier in the request layer).
 */
class ShowSectorUseCase extends UseCase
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
     * Executes the show/details preparation logic.
     *
     * Input contract:
     * - Expects ShowSectorDTO; otherwise returns FAILED_INVALID_DTO.
     *
     * Outcome:
     * - SUCCESS returns a SectorDetailsResource for UI rendering.
     * - FAILED represents missing model context or unexpected runtime failures.
     *
     * @param ?DTO $data
     * @return Response
     */
    public function handle(?DTO $data): Outcome
    {
        /**
         * STEP 1 — Enforce DTO boundary.
         * The show workflow requires a ShowSectorDTO carrying the target model context.
         */
        if (!$data instanceof ShowSectorDTO) {
            return new ShowSectorResponse(
                ShowSectorResult::FAILED_INVALID_DTO,
                null
            );
        }

        try {
            /**
             * STEP 2 — Retrieve the target model from the DTO boundary.
             * The model is expected to be resolved earlier (e.g., route-model binding).
             */
            $sector = $data->getModel();

            /**
             * STEP 3 — Guard clause: show requires an existing persisted model.
             * If missing, we cannot prepare the details' payload.
             */
            if (!$sector) {
                return new ShowSectorResponse(
                    ShowSectorResult::FAILED,
                    null
                );
            }

            /**
             * STEP 4 — Eager-load required relations.
             * Loading translations here avoids lazy-loading during serialization
             * and ensures consistent details payload composition.
             */
            $sector->load('translations');

            /**
             * STEP 5 — Map model to presentation projection.
             * Resource isolates the UI from direct Eloquent exposure and shapes the output.
             */
            $resource = SectorDetailsResource::make($sector);

            /**
             * STEP 6 — Return typed success response with the prepared details' payload.
             */
            return new ShowSectorResponse(
                ShowSectorResult::SUCCESS,
                $resource
            );

        } catch (Exception) {

            /**
             * STEP 7 — Failure fallback.
             * Any unexpected exception is mapped to a generic failure result without leaking details.
             */
            return new ShowSectorResponse(
                ShowSectorResult::FAILED,
                null
            );
        }
    }
}

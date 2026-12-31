<?php

namespace Ugarit\Artifacts\Company\Services\Statistic\UseCases;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Statistic\StatisticRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\SaveStatisticDTO;
use Ugarit\Artifacts\Company\Enums\Statistic\UseCases\SaveStatisticResult;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticResource;
use Ugarit\Artifacts\Company\Responses\Statistic\UseCases\SaveStatisticResponse;

/**
 * Creates or updates a Statistic model.
 *
 * Business role:
 * - Persists the Statistic core entity (create/update) via StatisticRepositoryInterface.
 * - Treats the incoming SaveStatisticDTO as the validated boundary for the save request.
 * - Returns a presentation-ready Resource projection for UI/API consumption.
 *
 * Flow:
 * SaveStatisticDTO (validated input boundary) →
 * repository->save() (returns DTO) →
 * StatisticResource (presentation projection) →
 * SaveStatisticResponse (result + resource).
 *
 * Notes:
 * - Translation synchronization is intentionally out of scope here and belongs to an orchestrating Service.
 * - Any Statistic-specific business rules (beyond pure persistence) should be enforced here if needed.
 */
class SaveStatisticUseCase extends UseCase
{
    /**
     * Binds this UseCase to the StatisticRepositoryInterface.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: UseCase depends on repository interface rather than a concrete implementation.
        $this->setRepository(StatisticRepositoryInterface::class);
    }

    /**
     * Executes the Statistic save workflow.
     *
     * Input contract:
     * - Expects SaveStatisticDTO; otherwise returns FAILED_INVALID_DTO.
     *
     * Outcome:
     * - SUCCESS returns a StatisticResource containing the saved entity snapshot.
     * - FAILED represents unexpected runtime or persistence exceptions.
     *
     * @param ?DTO $data
     * @return Response
     */
    public function handle(?DTO $data): Outcome
    {
        /**
         * STEP 1 — Enforce DTO boundary.
         * Only SaveStatisticDTO is accepted for create/update operations.
         */
        if (!$data instanceof SaveStatisticDTO) {
            return new SaveStatisticResponse(SaveStatisticResult::FAILED_INVALID_DTO);
        }

        try {
            /**
             * STEP 2 — Persist entity via repository.
             * Repository encapsulates persistence and returns a DTO representation of the saved entity.
             * This keeps the UseCase decoupled from Eloquent models.
             */
            $savedStatisticDTO = $this->repository->save($data);

            /**
             * STEP 3 — Map DTO to presentation projection.
             * Resource shapes the payload for UI/API and prevents leaking persistence internals.
             */
            $resource = StatisticResource::make($savedStatisticDTO);

            /**
             * STEP 4 — Return typed success response with the prepared payload.
             */
            return new SaveStatisticResponse(
                SaveStatisticResult::SUCCESS,
                $resource
            );
        } catch (Exception) {

            /**
             * STEP 5 — Failure fallback.
             * Any unexpected exception is mapped to a generic failure result (no exception details leaked).
             */
            return new SaveStatisticResponse(SaveStatisticResult::FAILED);
        }
    }
}

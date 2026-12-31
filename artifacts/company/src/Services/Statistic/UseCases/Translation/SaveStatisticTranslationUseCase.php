<?php

namespace Ugarit\Artifacts\Company\Services\Statistic\UseCases\Translation;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Statistic\StatisticTranslationRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\Translation\SaveStatisticTranslationDTO;
use Ugarit\Artifacts\Company\Enums\Statistic\UseCases\Translation\SaveStatisticTranslationResult;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\Translation\StatisticTranslationResource;
use Ugarit\Artifacts\Company\Responses\Statistic\UseCases\Translation\SaveStatisticTranslationResponse;

/**
 * Creates or updates a StatisticTranslation model.
 *
 * Business role:
 * - Persists a single translation row for a Statistic (create/update) via the repository.
 * - Returns a presentation-ready Resource for UI consumption.
 *
 * Flow:
 * SaveStatisticTranslationDTO (validated input boundary) →
 * repository->save() (returns DTO) →
 * StatisticTranslationResource (presentation projection) →
 * SaveStatisticTranslationResponse (result + resource).
 *
 * Notes:
 * - This UseCase does not interpret locale rules; it persists the provided translation payload as-is.
 * - Any higher-level translation synchronization (create/update/delete across locales) belongs to an orchestrating Service.
 */
class SaveStatisticTranslationUseCase extends UseCase
{
    /**
     * Bind this UseCase to the StatisticTranslation repository contract.
     * This keeps persistence behind an abstraction and allows swapping implementations.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: UseCase depends on interface, not concrete repository.
        $this->setRepository(StatisticTranslationRepositoryInterface::class);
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
        if (!$data instanceof SaveStatisticTranslationDTO) {
            return new SaveStatisticTranslationResponse(SaveStatisticTranslationResult::FAILED_INVALID_DTO);
        }

        try {
            /**
             * STEP 1 — Persist translation through repository.
             * Repository returns a DTO representation of the saved entity,
             * keeping the UseCase decoupled from Eloquent models.
             */
            $savedStatisticTranslationDTO = $this->repository->save($data);

            /**
             * STEP 2 — Convert DTO into a Resource projection.
             * Resource isolates the presentation layer from the persistence layer
             * and prepares the data for API/UI consumption.
             */
            $resource = StatisticTranslationResource::make($savedStatisticTranslationDTO);

            /**
             * STEP 3 — Return a typed success response.
             * Response encapsulates:
             * - operation result enum
             * - presentation payload
             */
            return new SaveStatisticTranslationResponse(
                SaveStatisticTranslationResult::SUCCESS,
                $resource
            );

        } catch (Exception) {

            /**
             * Fallback path:
             * Any unexpected exception is mapped to a generic failure result.
             * We intentionally do not leak exception details to the response layer.
             */
            return new SaveStatisticTranslationResponse(SaveStatisticTranslationResult::FAILED);
        }
    }
}

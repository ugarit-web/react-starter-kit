<?php

namespace Ugarit\Artifacts\Company\Services\Statistic\UseCases;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Statistic\StatisticRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\EditStatisticDTO;
use Ugarit\Artifacts\Company\Enums\Statistic\UseCases\EditStatisticResult;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticDetailsResource;
use Ugarit\Artifacts\Company\Responses\Statistic\UseCases\EditStatisticResponse;

/**
 * Prepares the Statistic edit workflow by loading the target model and required relations.
 *
 * Business role:
 * - Validates the DTO boundary for the "edit" operation.
 * - Ensures a target Statistic model exists (typically resolved before reaching this UseCase).
 * - Loads required relations (translations) and returns a UI-ready resource.
 *
 * Flow:
 * EditStatisticDTO (validated input boundary with a model) →
 * model existence check →
 * eager-load relations (translations) →
 * StatisticDetailsResource (presentation projection) →
 * EditStatisticsResponse (result and resource).
 *
 * Notes:
 * - This UseCase is read-only (no persistence).
 * - Any edit authorization checks can be enforced here (or earlier in the request layer).
 */
class EditStatisticUseCase extends UseCase
{
    /**
     * Binds this UseCase to the StatisticRepositoryInterface.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: depend on repository interface rather than a concrete implementation.
        $this->setRepository(StatisticRepositoryInterface::class);
    }

    /**
     * Executes the edit preparation logic.
     *
     * Input contract:
     * - Accepts null or EditStatisticDTO only.
     * - Any other DTO type returns FAILED_INVALID_DTO.
     *
     * Outcome:
     * - SUCCESS returns a StatisticDetailsResource for UI rendering.
     * - FAILED_INVALID_MODEL if the target model is missing.
     *
     * @param DTO|null $data
     * @return Response
     */
    public function handle(?DTO $data): Outcome
    {
        /**
         * STEP 1 — Enforce DTO boundary.
         * The edit workflow expects an EditStatisticDTO carrying the target model context.
         */
        if ($data !== null && !$data instanceof EditStatisticDTO) {
            return new EditStatisticResponse(EditStatisticResult::FAILED_INVALID_DTO);
        }

        try {
            /**
             * STEP 2 — Retrieve the target model.
             * The model is expected to be provided via the DTO boundary (e.g., route-model binding).
             */
            $statistic = $data->getModel();

            /**
             * STEP 3 — Guard clause: edit requires an existing persisted model.
             * If missing, we cannot prepare the edit payload.
             */
            if (!$statistic) {
                return new EditStatisticResponse(EditStatisticResult::FAILED_INVALID_MODEL);
            }

            /**
             * STEP 4 — Eager-load required relations.
             * Loading translations here avoids lazy-loading during serialization
             * and ensures consistent UI payload composition.
             */
            $statistic->load('translations');

            /**
             * STEP 5 — Map model to presentation projection.
             * Resource isolates the UI from direct Eloquent exposure and shapes the response payload.
             */
            $resource = StatisticDetailsResource::make($statistic);

            /**
             * STEP 6 — Return typed success response with the prepared edit payload.
             */
            return new EditStatisticResponse(
                EditStatisticResult::SUCCESS,
                $resource
            );

        } catch (Exception) {

            /**
             * STEP 7 — Failure fallback.
             * Any unexpected exception is mapped to a generic failure result without leaking details.
             */
            return new EditStatisticResponse(EditStatisticResult::FAILED);
        }
    }
}

<?php

namespace Ugarit\Artifacts\Company\Services\Statistic\UseCases\Translation;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Statistic\StatisticTranslationRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\Translation\DestroyStatisticTranslationDTO;
use Ugarit\Artifacts\Company\Enums\Statistic\UseCases\Translation\DestroyStatisticTranslationResult;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\Translation\StatisticTranslationResource;
use Ugarit\Artifacts\Company\Responses\Statistic\UseCases\Translation\DestroyStatisticTranslationResponse;

/**
 * Deletes a specific StatisticTranslation model after validating a user confirmation constraint.
 *
 * Business role:
 * - Enforces a safety confirmation rule: the provided name_confirmation must match the translation name.
 * - Performs the delete operation via the StatisticTranslationRepositoryInterface.
 *
 * Flow:
 * DestroyStatisticTranslationDTO (validated input boundary) →
 * confirmation check →
 * resource snapshot (pre-delete) →
 * repository->destroy() →
 * DestroyStatisticTranslationResponse (result and snapshot).
 *
 * Notes:
 * - A pre-delete Resource snapshot is created to preserve entity and locale context for UI messages (placeholders).
 */
class DestroyStatisticTranslationUseCase extends UseCase
{
    /**
     * Binds this UseCase to the StatisticTranslationRepositoryInterface.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Bind repository contract (dependency inversion): this UseCase depends on an interface, not implementation.
        $this->setRepository(StatisticTranslationRepositoryInterface::class);
    }

    /**
     * Executes the translation deletion workflow.
     *
     * Input contract:
     * - Expects DestroyStatisticTranslationDTO; otherwise returns FAILED_INVALID_DTO.
     *
     * Business rules:
     * - name_confirmation must match the current model name to prevent accidental deletion.
     *
     * @param ?DTO $data
     * @return Response
     */
    public function handle(?DTO $data): Outcome
    {
        // Guard: enforce DTO boundary for this UseCase.
        if (!$data instanceof DestroyStatisticTranslationDTO) {
            return new DestroyStatisticTranslationResponse(DestroyStatisticTranslationResult::FAILED_INVALID_DTO);
        }

        try {
            /**
             * STEP 1 — Confirmation safety check.
             * The delete request must include a name_confirmation that matches the persisted translation name.
             * This pattern reduces accidental destructive operations in the UI.
             */
            if ($data->name_confirmation !== $data->getModel()->name) {
                return new DestroyStatisticTranslationResponse(
                    DestroyStatisticTranslationResult::FAILED_NAME_MISMATCH
                );
            }

            /**
             * STEP 2 — Build a pre-delete snapshot for UI messaging.
             * We build the Resource BEFORE deletion so we still have access to:
             * - entity name
             * - locale
             * - any placeholders needed for toast/messages
             *
             * After deletion, the model might be unavailable or relations may not be safe to read.
             */
            $resource = StatisticTranslationResource::make($data->getModel());

            /**
             * STEP 3 — Execute delete via repository.
             * Repository handles persistence; UseCase enforces the business constraint & chooses the outcome.
             */
            $destroy = $this->repository->destroy($data);

            /**
             * STEP 4 — Map persistence result to a typed response.
             * If destroy returns false, treat it as a controlled failure and return snapshot for context.
             */
            if (!$destroy) {
                return new DestroyStatisticTranslationResponse(
                    DestroyStatisticTranslationResult::FAILED,
                    $resource
                );
            }

            /**
             * STEP 5 — Success outcome.
             * Return SUCCESS with the snapshot so messages can include entity/locale context.
             */
            return new DestroyStatisticTranslationResponse(
                DestroyStatisticTranslationResult::SUCCESS,
                $resource
            );
        } catch (Exception) {
            /**
             * Fallback: unexpected errors are reported as generic failure.
             * (We intentionally avoid leaking exception details in the response layer.)
             */
            return new DestroyStatisticTranslationResponse(DestroyStatisticTranslationResult::FAILED);
        }
    }
}

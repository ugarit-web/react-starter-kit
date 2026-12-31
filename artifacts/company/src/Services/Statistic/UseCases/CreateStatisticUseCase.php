<?php

namespace Ugarit\Artifacts\Company\Services\Statistic\UseCases;

use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Statistic\StatisticRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\SaveStatisticDTO;
use Ugarit\Artifacts\Company\Enums\Statistic\UseCases\CreateStatisticResult;
use Ugarit\Artifacts\Company\Responses\Statistic\UseCases\CreateStatisticResponse;

/**
 * Prepares the Statistic creation workflow (no persistence).
 *
 * Business role:
 * - Acts as the entry point for the "create" screen/flow.
 * - Enforces the DTO boundary for any optional defaults/draft payload.
 * - Keeps the creation initialization concerns separate from persistence (save/update).
 *
 * Flow:
 * (optional) SaveStatisticDTO →
 * DTO boundary validation →
 * CreateStatisticResponse (result).
 *
 * Notes:
 * - This UseCase is intentionally side-effect-free (no DB writes).
 * - Any permissions checks, defaults, or preconditions should be expressed here if/when needed.
 */
class CreateStatisticUseCase extends UseCase
{
    /**
     * Bind this UseCase to the Statistic repository contract.
     * Even though no persistence happens here, we keep the binding
     * to stay consistent with the architecture and allow future extension.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: UseCase depends on the repository interface, not implementation.
        $this->setRepository(StatisticRepositoryInterface::class);
    }

    /**
     * Execute the creation preparation logic.
     *
     * @param DTO|null $data
     * @return Response
     */
    public function handle(?DTO $data): Outcome
    {
        /**
         * STEP 1 — Enforce DTO boundary.
         * This UseCase optionally accepts SaveStatisticDTO containing
         * draft/default values (e.g., prefilled form state).
         *
         * Any other DTO type is considered a contract violation.
         */
        if ($data !== null && !$data instanceof SaveStatisticDTO) {
            return new CreateStatisticResponse(CreateStatisticResult::FAILED_INVALID_DTO);
        }

        /**
         * STEP 2 — Return success preparation response.
         *
         * No persistence occurs here.
         * This response simply signals that the system is ready
         * to render the create screen or proceed with the workflow.
         */
        return new CreateStatisticResponse(CreateStatisticResult::SUCCESS);
    }
}

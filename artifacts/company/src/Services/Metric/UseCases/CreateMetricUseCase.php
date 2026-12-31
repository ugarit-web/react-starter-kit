<?php

namespace Ugarit\Artifacts\Company\Services\Metric\UseCases;

use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Metric\MetricRepositoryInterface;
use Ugarit\Artifacts\Company\Contracts\Repositories\Statistic\StatisticRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Metric\UseCases\SaveMetricDTO;
use Ugarit\Artifacts\Company\Enums\Metric\UseCases\CreateMetricResult;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticCollection;
use Ugarit\Artifacts\Company\Responses\Metric\UseCases\CreateMetricResponse;

/**
 * Prepares the Metric creation workflow (no persistence).
 *
 * Business role:
 * - Acts as the entry point for the "create" screen/flow.
 * - Enforces the DTO boundary for any optional defaults/draft payload.
 * - Keeps the creation initialization concerns separate from persistence (save/update).
 *
 * Flow:
 * (optional) SaveMetricDTO →
 * DTO boundary validation →
 * CreateMetricResponse (result).
 *
 * Notes:
 * - This UseCase is intentionally side-effect-free (no DB writes).
 * - Any permissions checks, defaults, or preconditions should be expressed here if/when needed.
 */
class CreateMetricUseCase extends UseCase
{
    /**
     * Bind this UseCase to the Metric repository contract.
     * Even though no persistence happens here, we keep the binding
     * to stay consistent with the architecture and allow future extension.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: UseCase depends on the repository interface, not implementation.
        $this->setRepository(MetricRepositoryInterface::class);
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
         * This UseCase optionally accepts SaveMetricDTO containing
         * draft/default values (e.g., prefilled form state).
         *
         * Any other DTO type is considered a contract violation.
         */
        if ($data !== null && !$data instanceof SaveMetricDTO) {
            return new CreateMetricResponse(CreateMetricResult::FAILED_INVALID_DTO);
        }

        /**
         * STEP 2 — Return success preparation response.
         *
         * No persistence occurs here.
         * This response simply signals that the system is ready
         * to render the create screen or proceed with the workflow.
         */
        $statistics = new StatisticCollection($this->factory->make(StatisticRepositoryInterface::class)->all());

        return new CreateMetricResponse(
            CreateMetricResult::SUCCESS,
            null,
            $statistics,
        );
    }
}

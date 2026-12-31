<?php

namespace Ugarit\Artifacts\Company\Services\Metric\UseCases;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Metric\MetricRepositoryInterface;
use Ugarit\Artifacts\Company\Contracts\Repositories\Statistic\StatisticRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Metric\UseCases\IndexMetricDTO;
use Ugarit\Artifacts\Company\Enums\Metric\UseCases\IndexMetricsResult;
use Ugarit\Artifacts\Company\Http\Resources\Metric\MetricCollection;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticCollection;
use Ugarit\Artifacts\Company\Responses\Metric\UseCases\IndexMetricsResponse;

/**
 * Lists Metrics and returns a presentation-ready collection for the UI/API.
 *
 * Business role:
 * - Validates the DTO boundary for the index/list operation.
 * - Delegates data retrieval to the MetricRepositoryInterface.
 * - Wraps the returned dataset into a ResourceCollection projection for consistent output.
 *
 * Flow:
 * (optional) IndexMetricDTO (validated input boundary) →
 * repository->all() →
 * MetricCollection (presentation projection) →
 * IndexMetricsResponse (result and collection).
 *
 * Notes:
 * - This UseCase is read-only (no persistence).
 * - Filtering/pagination can be supported later via IndexMetricDTO and repository methods.
 */
class IndexMetricsUseCase extends UseCase
{
    /**
     * Binds this UseCase to the MetricRepositoryInterface.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: UseCase depends on an interface, not a concrete repository implementation.
        $this->setRepository(MetricRepositoryInterface::class);
    }

    /**
     * Executes the Metrics index/list workflow.
     *
     * Input contract:
     * - Accepts null or IndexMetricDTO only.
     * - Any other DTO type returns FAILED_INVALID_DTO.
     *
     * Outcome:
     * - SUCCESS returns MetricCollection as a UI/API-ready payload.
     * - FAILED represents unexpected runtime or persistence exceptions.
     *
     * @param DTO|null $data
     * @return Response
     */
    public function handle(?DTO $data): Outcome
    {
        /**
         * STEP 1 — Enforce DTO boundary.
         * Index operations may accept an optional DTO (for filters/pagination when supported).
         */
        if ($data !== null && !$data instanceof IndexMetricDTO) {
            return new IndexMetricsResponse(IndexMetricsResult::FAILED_INVALID_DTO);
        }

        try {
            /**
             * STEP 2 — Retrieve dataset via repository.
             * Repository encapsulates persistence concerns; this UseCase defines the application action "list".
             */
            $metrics = $this->repository->all();

            /**
             * STEP 3 — Map dataset to presentation projection.
             * ResourceCollection ensures consistent output formatting and isolates the UI from persistence details.
             */
            $resources   = new MetricCollection($metrics);
            $statistics  = new StatisticCollection($this->factory->make(StatisticRepositoryInterface::class)->all());

            /**
             * STEP 4 — Return typed success response with the prepared collection payload.
             */
            return new IndexMetricsResponse(
                IndexMetricsResult::SUCCESS,
                $resources,
                $statistics,
            );
        } catch (Exception) {

            /**
             * STEP 5 — Failure fallback.
             * Any unexpected error is mapped to a generic failure result (no exception details leaked).
             */
            return new IndexMetricsResponse(IndexMetricsResult::FAILED);
        }
    }
}

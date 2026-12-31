<?php

namespace Ugarit\Artifacts\Company\Services\Statistic\UseCases;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Statistic\StatisticRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Statistic\UseCases\IndexStatisticDTO;
use Ugarit\Artifacts\Company\Enums\Statistic\UseCases\IndexStatisticsResult;
use Ugarit\Artifacts\Company\Http\Resources\Statistic\StatisticCollection;
use Ugarit\Artifacts\Company\Responses\Statistic\UseCases\IndexStatisticsResponse;

/**
 * Lists Statistics and returns a presentation-ready collection for the UI/API.
 *
 * Business role:
 * - Validates the DTO boundary for the index/list operation.
 * - Delegates data retrieval to the StatisticRepositoryInterface.
 * - Wraps the returned dataset into a ResourceCollection projection for consistent output.
 *
 * Flow:
 * (optional) IndexStatisticDTO (validated input boundary) →
 * repository->all() →
 * StatisticCollection (presentation projection) →
 * IndexStatisticsResponse (result and collection).
 *
 * Notes:
 * - This UseCase is read-only (no persistence).
 * - Filtering/pagination can be supported later via IndexStatisticDTO and repository methods.
 */
class IndexStatisticsUseCase extends UseCase
{
    /**
     * Binds this UseCase to the StatisticRepositoryInterface.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: UseCase depends on an interface, not a concrete repository implementation.
        $this->setRepository(StatisticRepositoryInterface::class);
    }

    /**
     * Executes the Statistics index/list workflow.
     *
     * Input contract:
     * - Accepts null or IndexStatisticDTO only.
     * - Any other DTO type returns FAILED_INVALID_DTO.
     *
     * Outcome:
     * - SUCCESS returns StatisticCollection as a UI/API-ready payload.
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
        if ($data !== null && !$data instanceof IndexStatisticDTO) {
            return new IndexStatisticsResponse(IndexStatisticsResult::FAILED_INVALID_DTO);
        }

        try {
            /**
             * STEP 2 — Retrieve dataset via repository.
             * Repository encapsulates persistence concerns; this UseCase defines the application action "list".
             */
            $statistics = $this->repository->all();

            /**
             * STEP 3 — Map dataset to presentation projection.
             * ResourceCollection ensures consistent output formatting and isolates the UI from persistence details.
             */
            $resources = new StatisticCollection($statistics);

            /**
             * STEP 4 — Return typed success response with the prepared collection payload.
             */
            return new IndexStatisticsResponse(
                IndexStatisticsResult::SUCCESS,
                $resources
            );
        } catch (Exception) {

            /**
             * STEP 5 — Failure fallback.
             * Any unexpected error is mapped to a generic failure result (no exception details leaked).
             */
            return new IndexStatisticsResponse(IndexStatisticsResult::FAILED);
        }
    }
}

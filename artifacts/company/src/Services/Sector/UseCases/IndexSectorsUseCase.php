<?php

namespace Ugarit\Artifacts\Company\Services\Sector\UseCases;

use Exception;
use Heritage\Contracts\Container\BindingResolutionException;
use Heritage\DTOs\DTO;
use Heritage\Factories\RepositoryFactory;
use Heritage\Responses\Outcome;
use Heritage\Services\UseCase;
use Ugarit\Artifacts\Company\Contracts\Repositories\Sector\SectorRepositoryInterface;
use Ugarit\Artifacts\Company\DTOs\Sector\UseCases\IndexSectorDTO;
use Ugarit\Artifacts\Company\Enums\Sector\UseCases\IndexSectorsResult;
use Ugarit\Artifacts\Company\Http\Resources\Sector\SectorCollection;
use Ugarit\Artifacts\Company\Responses\Sector\UseCases\IndexSectorsResponse;

/**
 * Lists Sectors and returns a presentation-ready collection for the UI/API.
 *
 * Business role:
 * - Validates the DTO boundary for the index/list operation.
 * - Delegates data retrieval to the SectorRepositoryInterface.
 * - Wraps the returned dataset into a ResourceCollection projection for consistent output.
 *
 * Flow:
 * (optional) IndexSectorDTO (validated input boundary) →
 * repository->all() →
 * SectorCollection (presentation projection) →
 * IndexSectorsResponse (result and collection).
 *
 * Notes:
 * - This UseCase is read-only (no persistence).
 * - Filtering/pagination can be supported later via IndexSectorDTO and repository methods.
 */
class IndexSectorsUseCase extends UseCase
{
    /**
     * Binds this UseCase to the SectorRepositoryInterface.
     *
     * @throws BindingResolutionException
     */
    public function __construct(RepositoryFactory $factory)
    {
        parent::__construct($factory);

        // Dependency inversion: UseCase depends on an interface, not a concrete repository implementation.
        $this->setRepository(SectorRepositoryInterface::class);
    }

    /**
     * Executes the Sectors index/list workflow.
     *
     * Input contract:
     * - Accepts null or IndexSectorDTO only.
     * - Any other DTO type returns FAILED_INVALID_DTO.
     *
     * Outcome:
     * - SUCCESS returns SectorCollection as a UI/API-ready payload.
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
        if ($data !== null && !$data instanceof IndexSectorDTO) {
            return new IndexSectorsResponse(
                IndexSectorsResult::FAILED_INVALID_DTO,
                null
            );
        }

        try {
            /**
             * STEP 2 — Retrieve dataset via repository.
             * Repository encapsulates persistence concerns; this UseCase defines the application action "list".
             */
            $sectors = $this->repository->all();

            /**
             * STEP 3 — Map dataset to presentation projection.
             * ResourceCollection ensures consistent output formatting and isolates the UI from persistence details.
             */
            $resources = new SectorCollection($sectors);

            /**
             * STEP 4 — Return typed success response with the prepared collection payload.
             */
            return new IndexSectorsResponse(
                IndexSectorsResult::SUCCESS,
                $resources
            );
        } catch (Exception) {

            /**
             * STEP 5 — Failure fallback.
             * Any unexpected error is mapped to a generic failure result (no exception details leaked).
             */
            return new IndexSectorsResponse(
                IndexSectorsResult::FAILED,
                null
            );
        }
    }
}

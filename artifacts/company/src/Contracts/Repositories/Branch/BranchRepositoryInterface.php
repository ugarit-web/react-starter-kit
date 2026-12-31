<?php

namespace Ugarit\Artifacts\Company\Contracts\Repositories\Branch;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Company\Models\Branch;

/**
 * Repository contract for the Branch entity.
 *
 * Extends the base model repository to inherit common data access operations.
 * Additional branch-specific queries should be declared here.
 *
 * @extends ModelRepositoryInterface<Branch>
 */
interface BranchRepositoryInterface extends ModelRepositoryInterface
{
    // Define branch-specific data retrieval methods when needed.
}

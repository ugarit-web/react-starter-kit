<?php

namespace Ugarit\Artifacts\Company\Repositories\Branch;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Company\Contracts\Repositories\Branch\BranchRepositoryInterface;
use Ugarit\Artifacts\Company\Models\Branch;

/**
 * Repository implementation for Branch persistence operations.
 *
 * @extends ModelRepository<Branch>
 */
class BranchRepository extends ModelRepository implements BranchRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Branch  $model  Branch Eloquent model instance.
     */
    public function __construct(Branch $model)
    {
        parent::__construct($model);
    }
}

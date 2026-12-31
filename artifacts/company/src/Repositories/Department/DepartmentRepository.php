<?php

namespace Ugarit\Artifacts\Company\Repositories\Department;

use Heritage\Database\Eloquent\Builder;
use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Company\Contracts\Repositories\Department\DepartmentRepositoryInterface;
use Ugarit\Artifacts\Company\Models\Department;

/**
 * Repository implementation for Department persistence operations.
 *
 * @extends ModelRepository<Department>
 */
class DepartmentRepository extends ModelRepository implements DepartmentRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Department  $model  Department Eloquent model instance.
     */
    public function __construct(Department $model)
    {
        parent::__construct($model);
    }

    /**
     * Departments are always read with their branch.
     *
     * @return Builder
     */
    protected function query(): Builder
    {
        return parent::query()->with('branch');
    }
}

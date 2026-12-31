<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Capabilities\Department;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Company\Contracts\Repositories\Department\DepartmentRepositoryInterface;
use Ugarit\Artifacts\Company\Enums\Department\Capabilities\IndexDepartmentsResult;
use Ugarit\Artifacts\Company\Models\Department;
use Ugarit\Artifacts\Company\Outcomes\Department\DepartmentOutcome;
use Ugarit\Artifacts\Company\Parcels\Department\Capabilities\IndexDepartmentParcel;

/**
 * Lists departments with their branch: filtered (by branch, active), searched and sorted, as one page or all.
 */
#[Authorize('viewAny', Department::class)]
class IndexDepartmentsCapability extends Capability
{
    /**
     * @param  DepartmentRepositoryInterface  $departments  Department data access.
     */
    public function __construct(protected DepartmentRepositoryInterface $departments)
    {
        // Resolved by the container and promoted to $this->departments.
    }

    /**
     * List the departments matching the criteria.
     *
     * @param  IndexDepartmentParcel|null  $data  The listing criteria; none lists every department.
     * @return Outcome Successful outcome carrying the departments (a paginator when a page was requested).
     */
    protected function perform(?IndexDepartmentParcel $data = null): Outcome
    {
        return DepartmentOutcome::fromResult(IndexDepartmentsResult::SUCCESS, $this->departments->browse($data ?? new IndexDepartmentParcel));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return DepartmentOutcome::fromResult(IndexDepartmentsResult::FAILED);
    }
}

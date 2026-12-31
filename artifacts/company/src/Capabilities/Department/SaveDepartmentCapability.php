<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Capabilities\Department;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Company\Contracts\Repositories\Department\DepartmentRepositoryInterface;
use Ugarit\Artifacts\Company\Enums\Department\Capabilities\SaveDepartmentResult;
use Ugarit\Artifacts\Company\Models\Department;
use Ugarit\Artifacts\Company\Outcomes\Department\DepartmentOutcome;
use Ugarit\Artifacts\Company\Parcels\Department\Capabilities\SaveDepartmentParcel;

/**
 * Creates a Department under its branch, or updates the attached one.
 */
#[Authorize('save', Department::class)]
class SaveDepartmentCapability extends Capability
{
    /**
     * @param  DepartmentRepositoryInterface  $departments  Department data access.
     */
    public function __construct(protected DepartmentRepositoryInterface $departments)
    {
        // Resolved by the container and promoted to $this->departments.
    }

    /**
     * Save the department.
     *
     * @param  SaveDepartmentParcel  $data  Department attributes; an attached model is updated, otherwise one is created.
     * @return Outcome Successful outcome carrying the saved Department with its branch.
     */
    protected function perform(SaveDepartmentParcel $data): Outcome
    {
        return DepartmentOutcome::fromResult(SaveDepartmentResult::SUCCESS, $this->departments->save($data)->load('branch'));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return DepartmentOutcome::fromResult(SaveDepartmentResult::FAILED);
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Capabilities\Department;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Company\Contracts\Repositories\Department\DepartmentRepositoryInterface;
use Ugarit\Artifacts\Company\Enums\Department\Capabilities\ShowDepartmentResult;
use Ugarit\Artifacts\Company\Models\Department;
use Ugarit\Artifacts\Company\Outcomes\Department\DepartmentOutcome;
use Ugarit\Artifacts\Company\Parcels\Department\Capabilities\ShowDepartmentParcel;

/**
 * Loads a Department with its branch for display.
 */
#[Authorize('view', Department::class)]
class ShowDepartmentCapability extends Capability
{
    /**
     * @param  DepartmentRepositoryInterface  $departments  Department data access.
     */
    public function __construct(protected DepartmentRepositoryInterface $departments)
    {
        // Resolved by the container and promoted to $this->departments.
    }

    /**
     * Load the department.
     *
     * @param  ShowDepartmentParcel  $data  The attached Department model, or its id.
     * @return Outcome Successful outcome carrying the Department with its branch; failed when it is missing.
     */
    protected function perform(ShowDepartmentParcel $data): Outcome
    {
        $department = $data->getModel() ?? $this->departments->find($data->id);

        if (! $department) {
            return DepartmentOutcome::fromResult(ShowDepartmentResult::FAILED);
        }

        return DepartmentOutcome::fromResult(ShowDepartmentResult::SUCCESS, $department->loadMissing('branch'));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return DepartmentOutcome::fromResult(ShowDepartmentResult::FAILED);
    }
}

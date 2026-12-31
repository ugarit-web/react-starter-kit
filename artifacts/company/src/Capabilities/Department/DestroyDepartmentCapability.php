<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Capabilities\Department;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Company\Contracts\Repositories\Department\DepartmentRepositoryInterface;
use Ugarit\Artifacts\Company\Enums\Department\Capabilities\DestroyDepartmentResult;
use Ugarit\Artifacts\Company\Models\Department;
use Ugarit\Artifacts\Company\Outcomes\Department\DepartmentOutcome;
use Ugarit\Artifacts\Company\Parcels\Department\Capabilities\DestroyDepartmentParcel;

/**
 * Deletes a Department (soft, or permanently with `force`).
 */
#[Authorize('delete', Department::class)]
class DestroyDepartmentCapability extends Capability
{
    /**
     * @param  DepartmentRepositoryInterface  $departments  Department data access.
     */
    public function __construct(protected DepartmentRepositoryInterface $departments)
    {
        // Resolved by the container and promoted to $this->departments.
    }

    /**
     * Delete the department.
     *
     * @param  DestroyDepartmentParcel  $data  The attached Department model or its id; `force` deletes permanently.
     * @return Outcome Successful outcome carrying the attached Department, if any; failed when none matches.
     */
    protected function perform(DestroyDepartmentParcel $data): Outcome
    {
        return DepartmentOutcome::fromResult(
            $this->departments->destroy($data) ? DestroyDepartmentResult::SUCCESS : DestroyDepartmentResult::FAILED,
            $data->getModel()
        );
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return DepartmentOutcome::fromResult(DestroyDepartmentResult::FAILED);
    }
}

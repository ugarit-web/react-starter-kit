<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Capabilities\Department;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Company\Enums\Department\Capabilities\CreateDepartmentResult;
use Ugarit\Artifacts\Company\Models\Department;
use Ugarit\Artifacts\Company\Outcomes\Department\DepartmentOutcome;
use Ugarit\Artifacts\Company\Parcels\Department\Capabilities\CreateDepartmentParcel;

/**
 * Prepares the Department creation form (no persistence); the form loads its branch choices from the branches listing.
 */
#[Authorize('create', Department::class)]
class CreateDepartmentCapability extends Capability
{
    /**
     * Prepare the creation form.
     *
     * @param  CreateDepartmentParcel|null  $data  Optional creation context; the form needs no input.
     * @return Outcome Successful outcome without payload.
     */
    protected function perform(?CreateDepartmentParcel $data = null): Outcome
    {
        return DepartmentOutcome::fromResult(CreateDepartmentResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return DepartmentOutcome::fromResult(CreateDepartmentResult::FAILED);
    }
}

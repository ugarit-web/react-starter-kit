<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Capabilities\Permission;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authorization\Enums\Permission\Capabilities\CreatePermissionResult;
use Ugarit\Artifacts\Authorization\Models\Permission;
use Ugarit\Artifacts\Authorization\Outcomes\Permission\PermissionOutcome;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\CreatePermissionParcel;

/**
 * Prepares the Permission creation form (no persistence).
 */
#[Authorize('create', Permission::class)]
class CreatePermissionCapability extends Capability
{
    /**
     * Inject the repository contracts this capability needs, e.g.
     * `protected BranchRepositoryInterface $branches`.
     */
    public function __construct()
    {
        // Promoted constructor parameters are resolved by the container.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  CreatePermissionParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreatePermissionParcel $data = null): Outcome
    {
        return PermissionOutcome::fromResult(CreatePermissionResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return PermissionOutcome::fromResult(CreatePermissionResult::FAILED);
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Capabilities\Permission;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\Permission\PermissionRepositoryInterface;
use Ugarit\Artifacts\Authorization\Enums\Permission\Capabilities\IndexPermissionsResult;
use Ugarit\Artifacts\Authorization\Models\Permission;
use Ugarit\Artifacts\Authorization\Outcomes\Permission\PermissionOutcome;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\IndexPermissionParcel;

/**
 * Lists the Permission records matching the criteria: filtered, searched and sorted, as one page or all.
 */
#[Authorize('viewAny', Permission::class)]
class IndexPermissionsCapability extends Capability
{
    /**
     * @param  PermissionRepositoryInterface  $permissions  Data access for this capability.
     */
    public function __construct(protected PermissionRepositoryInterface $permissions)
    {
        // Resolved by the container and promoted to $this->permissions.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  IndexPermissionParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?IndexPermissionParcel $data = null): Outcome
    {
        return PermissionOutcome::fromResult(IndexPermissionsResult::SUCCESS, $this->permissions->browse($data ?? new IndexPermissionParcel));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return PermissionOutcome::fromResult(IndexPermissionsResult::FAILED);
    }
}

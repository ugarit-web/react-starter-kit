<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Capabilities\RolePermission;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\RolePermission\RolePermissionRepositoryInterface;
use Ugarit\Artifacts\Authorization\Enums\RolePermission\Capabilities\ShowRolePermissionResult;
use Ugarit\Artifacts\Authorization\Models\RolePermission;
use Ugarit\Artifacts\Authorization\Outcomes\RolePermission\RolePermissionOutcome;
use Ugarit\Artifacts\Authorization\Parcels\RolePermission\Capabilities\ShowRolePermissionParcel;

/**
 * Loads a RolePermission for display.
 */
#[Authorize('view', RolePermission::class)]
class ShowRolePermissionCapability extends Capability
{
    /**
     * @param  RolePermissionRepositoryInterface  $rolePermissions  Data access for this capability.
     */
    public function __construct(protected RolePermissionRepositoryInterface $rolePermissions)
    {
        // Resolved by the container and promoted to $this->rolePermissions.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  ShowRolePermissionParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(ShowRolePermissionParcel $data): Outcome
    {
        $rolePermission = $data->getModel() ?? $this->rolePermissions->find($data->id);

        if (! $rolePermission) {
            return RolePermissionOutcome::fromResult(ShowRolePermissionResult::FAILED);
        }

        return RolePermissionOutcome::fromResult(ShowRolePermissionResult::SUCCESS, $rolePermission);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return RolePermissionOutcome::fromResult(ShowRolePermissionResult::FAILED);
    }
}

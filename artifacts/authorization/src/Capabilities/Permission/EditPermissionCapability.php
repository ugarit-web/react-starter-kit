<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Capabilities\Permission;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\Permission\PermissionRepositoryInterface;
use Ugarit\Artifacts\Authorization\Enums\Permission\Capabilities\EditPermissionResult;
use Ugarit\Artifacts\Authorization\Models\Permission;
use Ugarit\Artifacts\Authorization\Outcomes\Permission\PermissionOutcome;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\EditPermissionParcel;

/**
 * Loads a Permission with its translations for its edit form.
 */
#[Authorize('update', Permission::class)]
class EditPermissionCapability extends Capability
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
     * @param  EditPermissionParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(EditPermissionParcel $data): Outcome
    {
        $permission = $data->getModel() ?? $this->permissions->find($data->id);

        if (! $permission) {
            return PermissionOutcome::fromResult(EditPermissionResult::FAILED);
        }

        return PermissionOutcome::fromResult(EditPermissionResult::SUCCESS, $permission->loadMissing(['translations']));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return PermissionOutcome::fromResult(EditPermissionResult::FAILED);
    }
}

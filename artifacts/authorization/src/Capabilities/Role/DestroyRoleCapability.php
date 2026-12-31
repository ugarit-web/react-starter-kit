<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Capabilities\Role;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\Role\RoleRepositoryInterface;
use Ugarit\Artifacts\Authorization\Enums\Role\Capabilities\DestroyRoleResult;
use Ugarit\Artifacts\Authorization\Models\Role;
use Ugarit\Artifacts\Authorization\Outcomes\Role\RoleOutcome;
use Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\DestroyRoleParcel;

/**
 * Deletes a Role (permanently with `force`).
 */
#[Authorize('delete', Role::class)]
class DestroyRoleCapability extends Capability
{
    /**
     * @param  RoleRepositoryInterface  $roles  Data access for this capability.
     */
    public function __construct(protected RoleRepositoryInterface $roles)
    {
        // Resolved by the container and promoted to $this->roles.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  DestroyRoleParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(DestroyRoleParcel $data): Outcome
    {
        return $this->roles->destroy($data)
            ? RoleOutcome::fromResult(DestroyRoleResult::SUCCESS, $data->getModel())
            : RoleOutcome::fromResult(DestroyRoleResult::FAILED);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return RoleOutcome::fromResult(DestroyRoleResult::FAILED);
    }
}

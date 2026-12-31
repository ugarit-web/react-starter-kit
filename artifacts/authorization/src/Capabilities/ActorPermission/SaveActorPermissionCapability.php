<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Capabilities\ActorPermission;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\ActorPermission\ActorPermissionRepositoryInterface;
use Ugarit\Artifacts\Authorization\Enums\ActorPermission\Capabilities\SaveActorPermissionResult;
use Ugarit\Artifacts\Authorization\Models\ActorPermission;
use Ugarit\Artifacts\Authorization\Outcomes\ActorPermission\ActorPermissionOutcome;
use Ugarit\Artifacts\Authorization\Parcels\ActorPermission\Capabilities\SaveActorPermissionParcel;

/**
 * Creates a ActorPermission, or updates the attached one.
 */
#[Authorize('save', ActorPermission::class)]
class SaveActorPermissionCapability extends Capability
{
    /**
     * @param  ActorPermissionRepositoryInterface  $actorPermissions  Data access for this capability.
     */
    public function __construct(protected ActorPermissionRepositoryInterface $actorPermissions)
    {
        // Resolved by the container and promoted to $this->actorPermissions.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  SaveActorPermissionParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(SaveActorPermissionParcel $data): Outcome
    {
        return ActorPermissionOutcome::fromResult(SaveActorPermissionResult::SUCCESS, $this->actorPermissions->save($data));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ActorPermissionOutcome::fromResult(SaveActorPermissionResult::FAILED);
    }
}

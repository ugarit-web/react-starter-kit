<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Capabilities\ActorRole;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\ActorRole\ActorRoleRepositoryInterface;
use Ugarit\Artifacts\Authorization\Enums\ActorRole\Capabilities\EditActorRoleResult;
use Ugarit\Artifacts\Authorization\Models\ActorRole;
use Ugarit\Artifacts\Authorization\Outcomes\ActorRole\ActorRoleOutcome;
use Ugarit\Artifacts\Authorization\Parcels\ActorRole\Capabilities\EditActorRoleParcel;

/**
 * Loads a ActorRole for its edit form.
 */
#[Authorize('update', ActorRole::class)]
class EditActorRoleCapability extends Capability
{
    /**
     * @param  ActorRoleRepositoryInterface  $actorRoles  Data access for this capability.
     */
    public function __construct(protected ActorRoleRepositoryInterface $actorRoles)
    {
        // Resolved by the container and promoted to $this->actorRoles.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  EditActorRoleParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(EditActorRoleParcel $data): Outcome
    {
        $actorRole = $data->getModel() ?? $this->actorRoles->find($data->id);

        if (! $actorRole) {
            return ActorRoleOutcome::fromResult(EditActorRoleResult::FAILED);
        }

        return ActorRoleOutcome::fromResult(EditActorRoleResult::SUCCESS, $actorRole);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ActorRoleOutcome::fromResult(EditActorRoleResult::FAILED);
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Capabilities\Actor;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Identity\Enums\Actor\Capabilities\CreateActorResult;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Identity\Outcomes\Actor\ActorOutcome;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\CreateActorParcel;

/**
 * Prepares the Actor creation form (no persistence).
 */
#[Authorize('create', Actor::class)]
class CreateActorCapability extends Capability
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
     * @param  CreateActorParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreateActorParcel $data = null): Outcome
    {
        return ActorOutcome::fromResult(CreateActorResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ActorOutcome::fromResult(CreateActorResult::FAILED);
    }
}

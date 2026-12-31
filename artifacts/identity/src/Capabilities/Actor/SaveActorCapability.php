<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Capabilities\Actor;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Identity\Contracts\Repositories\Actor\ActorRepositoryInterface;
use Ugarit\Artifacts\Identity\Enums\Actor\Capabilities\SaveActorResult;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Identity\Outcomes\Actor\ActorOutcome;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\SaveActorParcel;

/**
 * Creates a Actor, or updates the attached one.
 */
#[Authorize('save', Actor::class)]
class SaveActorCapability extends Capability
{
    /**
     * @param  ActorRepositoryInterface  $actors  Data access for this capability.
     */
    public function __construct(protected ActorRepositoryInterface $actors)
    {
        // Resolved by the container and promoted to $this->actors.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  SaveActorParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(SaveActorParcel $data): Outcome
    {
        return ActorOutcome::fromResult(SaveActorResult::SUCCESS, $this->actors->save($data));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ActorOutcome::fromResult(SaveActorResult::FAILED);
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Capabilities\Actor;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Identity\Contracts\Repositories\Actor\ActorRepositoryInterface;
use Ugarit\Artifacts\Identity\Enums\Actor\Capabilities\EditActorResult;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Identity\Outcomes\Actor\ActorOutcome;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\EditActorParcel;

/**
 * Loads a Actor with its translations for its edit form.
 */
#[Authorize('update', Actor::class)]
class EditActorCapability extends Capability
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
     * @param  EditActorParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(EditActorParcel $data): Outcome
    {
        $actor = $data->getModel() ?? $this->actors->find($data->id);

        if (! $actor) {
            return ActorOutcome::fromResult(EditActorResult::FAILED);
        }

        return ActorOutcome::fromResult(EditActorResult::SUCCESS, $actor->loadMissing(['translations']));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ActorOutcome::fromResult(EditActorResult::FAILED);
    }
}

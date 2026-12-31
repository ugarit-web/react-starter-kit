<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Features\Auth;

use Heritage\Features\Feature;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Authentication\Enums\Auth\LoginResult;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Auth\SwitchActorParcel;
use Ugarit\Artifacts\Identity\Contracts\Repositories\Actor\ActorRepositoryInterface;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Identity\Support\ActorContext;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Switches the authenticated User's active operational Actor stored in session
 * after verifying ownership and active status via ActorContext.
 */
class SwitchActorFeature extends Feature
{
    /**
     * Initialize the feature with actor repository and session context dependencies.
     *
     * @param  ActorRepositoryInterface  $actors  Repository contract for Actor lookups.
     * @param  ActorContext  $actorContext  Session manager for the active operational Actor.
     */
    public function __construct(
        protected ActorRepositoryInterface $actors,
        protected ActorContext $actorContext,
    ) {}

    /**
     * Execute the actor context switch workflow.
     *
     * @param  SwitchActorParcel  $data  Typed parcel containing the user and target actor_id.
     * @return Outcome AuthOutcome carrying the activated Actor on success or ACTOR_NOT_AUTHORIZED on denial.
     */
    protected function perform(SwitchActorParcel $data): Outcome
    {
        if (! $data->user instanceof User || $data->actor_id === null) {
            return AuthOutcome::fromResult(LoginResult::ACTOR_NOT_AUTHORIZED);
        }

        $actor = $this->actors->find($data->actor_id);

        if (! $actor instanceof Actor || ! $this->actorContext->switch($data->user, $actor)) {
            return AuthOutcome::fromResult(LoginResult::ACTOR_NOT_AUTHORIZED);
        }

        return AuthOutcome::fromResult(LoginResult::SUCCESS, $actor);
    }
}

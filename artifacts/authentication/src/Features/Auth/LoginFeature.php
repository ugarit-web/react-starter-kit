<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Features\Auth;

use Heritage\Features\Feature;
use Heritage\Outcomes\Outcome;
use Heritage\Parcels\Parcel;
use Heritage\Validation\ValidationException;
use Ugarit\Artifacts\Authentication\Capabilities\Auth\FindUserByIdentifierCapability;
use Ugarit\Artifacts\Authentication\Capabilities\Auth\VerifyUserPasswordCapability;
use Ugarit\Artifacts\Authentication\Enums\Auth\LoginResult;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Auth\FindUserParcel;
use Ugarit\Artifacts\Authentication\Parcels\Auth\LoginParcel;
use Ugarit\Artifacts\Authentication\Parcels\Auth\VerifyPasswordParcel;
use Ugarit\Artifacts\Identity\Contracts\Repositories\Actor\ActorRepositoryInterface;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Identity\Support\ActorContext;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Class LoginFeature
 *
 * Feature workflow orchestrating user credential authentication, identity resolution,
 * active entity status verification, lockout checks, immutable security audits,
 * and active operational Actor binding in session.
 */
class LoginFeature extends Feature
{
    /**
     * Initialize the feature with finder, verification, and actor context dependencies.
     *
     * @param  FindUserByIdentifierCapability  $finder  Capability resolving user by identifier.
     * @param  VerifyUserPasswordCapability  $verifier  Capability executing password verification against repository.
     * @param  ActorRepositoryInterface  $actors  Repository contract for resolving operational actors.
     * @param  ActorContext  $actorContext  Session context manager for the active Actor.
     */
    public function __construct(
        protected FindUserByIdentifierCapability $finder,
        protected VerifyUserPasswordCapability $verifier,
        protected ActorRepositoryInterface $actors,
        protected ActorContext $actorContext,
    ) {}

    /**
     * Execute the authentication workflow through atomic capabilities.
     *
     * @param  Parcel  $data  Incoming login parcel boundary.
     * @return Outcome AuthOutcome carrying result status and authenticated user instance.
     */
    protected function perform(Parcel $data): Outcome
    {
        if (! $data instanceof LoginParcel) {
            return AuthOutcome::fromResult(LoginResult::INVALID_CREDENTIALS);
        }

        $identifier = trim((string) $data->identifier);

        // 1. Resolve user by username or primary verified contact strictly via finder capability
        $findOutcome = $this->finder->handle(new FindUserParcel($identifier));

        if (! $findOutcome->success || ! $findOutcome->data instanceof User) {
            return AuthOutcome::fromResult(LoginResult::USER_NOT_FOUND);
        }

        /** @var User $user */
        $user = $findOutcome->data;

        // 2. Enforce active entity account status check
        if ($user->entity && $user->entity->status !== 'active') {
            return AuthOutcome::fromResult(LoginResult::ACCOUNT_INACTIVE, $user);
        }

        // 3. Verify password via verification capability
        $verifyOutcome = $this->verifier->handle(new VerifyPasswordParcel(
            user: $user,
            password: (string) $data->password,
            ip_address: $data->ip_address,
            user_agent: $data->user_agent,
        ));

        if (! $verifyOutcome->success) {
            return $verifyOutcome;
        }

        // 4. Bind the active operational Actor in session
        if ($data->context_entity_id !== null) {
            $scopedActor = $this->actors->all()
                ->where('entity_id', $user->entity_id)
                ->where('context_id', $data->context_entity_id)
                ->where('is_active', true)
                ->first();

            if (! $scopedActor instanceof Actor) {
                $this->actorContext->clear();

                return AuthOutcome::fromResult(LoginResult::ACTOR_NOT_AUTHORIZED, $user);
            }

            $this->actorContext->set($scopedActor);
        } else {
            // Default to the user's first active operational Actor when no specific context is requested
            $defaultActor = $this->actors->all()
                ->where('entity_id', $user->entity_id)
                ->where('is_active', true)
                ->first();

            if ($defaultActor instanceof Actor) {
                $this->actorContext->set($defaultActor);
            }
        }

        return $verifyOutcome;
    }

    /**
     * Authenticate a user from a LoginParcel and return the resolved User model instance (Fortify bridge).
     *
     * @param  LoginParcel  $parcel
     * @return User
     *
     * @throws ValidationException When credentials, account status, actor authorization, or lockout checks fail.
     */
    public function authenticate(LoginParcel $parcel): User
    {
        /** @var AuthOutcome $outcome */
        $outcome = $this->handle($parcel);

        if ($outcome->result === LoginResult::ACCOUNT_LOCKED) {
            throw ValidationException::withMessages([
                'email' => [trans('auth.locked', [], 'Too many failed login attempts. Your account is temporarily locked.')],
            ]);
        }

        if ($outcome->result === LoginResult::ACCOUNT_INACTIVE) {
            throw ValidationException::withMessages([
                'email' => [trans('auth.inactive', [], 'Your account is currently inactive.')],
            ]);
        }

        if ($outcome->result === LoginResult::ACTOR_NOT_AUTHORIZED) {
            throw ValidationException::withMessages([
                'email' => [trans('auth.actor_not_authorized', [], 'You are not authorized to act within the selected organization.')],
            ]);
        }

        if (! $outcome->success || ! $outcome->data instanceof User) {
            throw ValidationException::withMessages([
                'email' => [trans('auth.failed')],
            ]);
        }

        return $outcome->data;
    }
}

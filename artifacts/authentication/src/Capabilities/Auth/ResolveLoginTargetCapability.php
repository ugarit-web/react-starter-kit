<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Auth;

use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Enums\Auth\LoginResult;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Auth\FindUserParcel;
use Ugarit\Artifacts\Contacts\Contracts\Repositories\Contact\ContactRepositoryInterface;
use Ugarit\Artifacts\Identity\Models\Entity;
use Ugarit\Artifacts\Users\Contracts\Repositories\User\UserRepositoryInterface;

/**
 * Resolves a login identifier (username, personal email/phone, or organization email/phone)
 * into either a direct human User or a target organization Entity requiring personal User
 * verification before activating a scoped Actor in session.
 */
class ResolveLoginTargetCapability extends Capability
{
    /**
     * Initialize the capability with required repository contracts.
     *
     * @param  UserRepositoryInterface  $users  Repository contract for user accounts.
     * @param  ContactRepositoryInterface  $contacts  Repository contract for contact channels.
     */
    public function __construct(
        protected UserRepositoryInterface $users,
        protected ContactRepositoryInterface $contacts,
    ) {}

    /**
     * Execute login target resolution.
     *
     * @param  FindUserParcel  $data  Typed parcel transporting the identifier.
     * @return Outcome AuthOutcome carrying a User (direct login), an Entity (requires user verification), or USER_NOT_FOUND.
     */
    protected function perform(FindUserParcel $data): Outcome
    {
        $normalized = trim($data->identifier);

        if ($normalized === '') {
            return AuthOutcome::fromResult(LoginResult::USER_NOT_FOUND);
        }

        // 1. Direct lookup by unique username
        $user = $this->users->findByUsername($normalized);

        if ($user) {
            return AuthOutcome::fromResult(LoginResult::SUCCESS, $user);
        }

        // 2. Lookup by verified/registered contact channel (email or phone)
        $contact = $this->contacts->findByValue($normalized);
        $entity = $contact?->entity;

        if (! $entity instanceof Entity) {
            return AuthOutcome::fromResult(LoginResult::USER_NOT_FOUND);
        }

        // 3. Reject inactive entities early
        if ($entity->status !== 'active') {
            return AuthOutcome::fromResult(LoginResult::ACCOUNT_INACTIVE, $entity);
        }

        // 4. If the contact belongs to a human User, allow direct authentication
        if ($entity->user) {
            return AuthOutcome::fromResult(LoginResult::SUCCESS, $entity->user);
        }

        // 5. Organization/non-user Entity: require the person to authenticate with their own User account
        return AuthOutcome::fromResult(LoginResult::REQUIRES_USER_VERIFICATION, $entity);
    }

    /**
     * Build the failure outcome when perform() throws an unexpected exception.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return AuthOutcome::fromResult(LoginResult::USER_NOT_FOUND);
    }
}

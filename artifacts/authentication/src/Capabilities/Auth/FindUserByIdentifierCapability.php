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
use Ugarit\Artifacts\Users\Contracts\Repositories\User\UserRepositoryInterface;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Class FindUserByIdentifierCapability
 *
 * Execution capability responsible for resolving an active User instance by username or primary verified
 * contact channel (email/phone) strictly through repository contracts.
 */
class FindUserByIdentifierCapability extends Capability
{
    /**
     * Initialize the capability with required repository contracts.
     *
     * @param UserRepositoryInterface $users Repository contract for user accounts.
     * @param ContactRepositoryInterface $contacts Repository contract for communication channels.
     */
    public function __construct(
        protected UserRepositoryInterface $users,
        protected ContactRepositoryInterface $contacts,
    ) {}

    /**
     * Execute the capability business logic via typed parcel and repository contracts.
     *
     * @param FindUserParcel $data Typed parcel transporting the identifier to resolve.
     * @return Outcome AuthOutcome containing the resolved User model or USER_NOT_FOUND result.
     */
    protected function perform(FindUserParcel $data): Outcome
    {
        $normalized = trim($data->identifier);

        if ($normalized === '') {
            return AuthOutcome::fromResult(LoginResult::USER_NOT_FOUND);
        }

        // 1. Query user repository by unique username
        $user = $this->users->findByUsername($normalized);

        if ($user) {
            return AuthOutcome::fromResult(LoginResult::SUCCESS, $user);
        }

        // 2. Query contact repository by contact channel value (email / phone)
        $contact = $this->contacts->findByValue($normalized);

        if ($contact?->entity?->user) {
            return AuthOutcome::fromResult(LoginResult::SUCCESS, $contact->entity->user);
        }

        return AuthOutcome::fromResult(LoginResult::USER_NOT_FOUND);
    }

    /**
     * Convenience helper to resolve a user by identifier, delegating cleanly to the capability pipeline.
     *
     * @param string $identifier
     * @return User|null
     */
    public function find(string $identifier): ?User
    {
        $outcome = $this->handle(new FindUserParcel($identifier));

        return $outcome->data instanceof User ? $outcome->data : null;
    }

    /**
     * Build the failure outcome when perform() throws an unexpected exception.
     *
     * @param Throwable $e
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return AuthOutcome::fromResult(LoginResult::USER_NOT_FOUND);
    }
}

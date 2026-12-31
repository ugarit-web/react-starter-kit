<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Auth;

use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\Password\PasswordRepositoryInterface;
use Ugarit\Artifacts\Authentication\Enums\Auth\RegisterResult;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Auth\SaveUserPasswordParcel;

/**
 * Class SaveUserPasswordCapability
 *
 * Execution capability responsible for setting a user's password through the
 * PasswordRepositoryInterface with central Argon2id governance and anti-reuse enforcement.
 */
class SaveUserPasswordCapability extends Capability
{
    /**
     * Initialize the capability with the password repository contract.
     *
     * @param PasswordRepositoryInterface $passwords Data access repository contract.
     */
    public function __construct(
        protected PasswordRepositoryInterface $passwords,
    ) {}

    /**
     * Execute the capability business logic via the repository layer.
     *
     * @param SaveUserPasswordParcel $data Typed input parcel carrying target user and password.
     * @return Outcome Result envelope carrying the newly persisted active password record.
     */
    protected function perform(SaveUserPasswordParcel $data): Outcome
    {
        if (! $data->user || empty($data->password)) {
            return AuthOutcome::fromResult(RegisterResult::FAILED);
        }

        $password = $this->passwords->setPassword($data->user, (string) $data->password);

        return AuthOutcome::fromResult(RegisterResult::SUCCESS, $password);
    }

    /**
     * Build the failure outcome when perform() throws an exception.
     *
     * @param Throwable $e
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return AuthOutcome::fromResult(RegisterResult::FAILED);
    }
}

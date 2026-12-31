<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Password;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\Password\PasswordRepositoryInterface;
use Ugarit\Artifacts\Authentication\Enums\Password\Capabilities\SavePasswordResult;
use Ugarit\Artifacts\Authentication\Models\Password;
use Ugarit\Artifacts\Authentication\Outcomes\Password\PasswordOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Password\Capabilities\SavePasswordParcel;

/**
 * Creates a Password, or updates the attached one.
 */
#[Authorize('save', Password::class)]
class SavePasswordCapability extends Capability
{
    /**
     * @param  PasswordRepositoryInterface  $passwords  Data access for this capability.
     */
    public function __construct(protected PasswordRepositoryInterface $passwords)
    {
        // Resolved by the container and promoted to $this->passwords.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  SavePasswordParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(SavePasswordParcel $data): Outcome
    {
        return PasswordOutcome::fromResult(SavePasswordResult::SUCCESS, $this->passwords->save($data));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return PasswordOutcome::fromResult(SavePasswordResult::FAILED);
    }
}

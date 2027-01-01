<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Auth;

use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Heritage\Parcels\Parcel;
use Heritage\Validation\Rules\Password;
use Throwable;
use Ugarit\Artifacts\Authentication\Enums\Auth\RegisterResult;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;

/**
 * Capability preparing the view data required to render the user registration page.
 *
 * Keeps password rule derivation inside the Authentication domain layer so
 * controllers remain strictly thin responder dispatchers.
 */
class CreateRegistrationCapability extends Capability
{
    /**
     * Assemble the registration form metadata payload.
     *
     * @param  Parcel|null  $data  Unused optional input parcel.
     * @return Outcome AuthOutcome carrying passwordRules for the registration UI.
     */
    protected function perform(?Parcel $data = null): Outcome
    {
        return AuthOutcome::fromResult(RegisterResult::SUCCESS, [
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
        ]);
    }

    /**
     * Return a failure AuthOutcome when preparing registration view data fails.
     *
     * @param  Throwable  $e  The raised exception.
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return AuthOutcome::fromResult(RegisterResult::FAILED);
    }
}

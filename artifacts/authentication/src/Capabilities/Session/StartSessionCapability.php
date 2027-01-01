<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Capabilities\Session;

use Heritage\Auth\Events\Registered;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Heritage\Support\Facades\Auth;
use Throwable;
use Ugarit\Artifacts\Authentication\Enums\Auth\RegisterResult;
use Ugarit\Artifacts\Authentication\Outcomes\Auth\AuthOutcome;
use Ugarit\Artifacts\Authentication\Parcels\Session\Capabilities\StartSessionParcel;

/**
 * Atomic session capability responsible for establishing an authenticated web session,
 * regenerating the session identifier to prevent fixation attacks, and optionally
 * dispatching the Registered event for newly created user accounts.
 */
class StartSessionCapability extends Capability
{
    /**
     * Log the user into the default web guard and regenerate the session ID.
     *
     * @param  StartSessionParcel  $data  Typed parcel carrying the User model and session flags.
     * @return Outcome AuthOutcome carrying the authenticated User instance.
     */
    protected function perform(StartSessionParcel $data): Outcome
    {
        // Dispatch the Registered event when invoked from a new-account registration flow.
        if ($data->fire_registered_event) {
            event(new Registered($data->user));
        }

        // Authenticate the user against the session-based web guard.
        Auth::guard('web')->login($data->user, $data->remember);

        // Regenerate the session token to protect against session fixation attacks.
        $request = request();
        if ($request && $request->hasSession()) {
            $request->session()->regenerate();
        }

        return AuthOutcome::fromResult(RegisterResult::SUCCESS, $data->user);
    }

    /**
     * Return a failure AuthOutcome when session initialization raises an exception.
     *
     * @param  Throwable  $e  The raised exception.
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return AuthOutcome::fromResult(RegisterResult::FAILED);
    }
}

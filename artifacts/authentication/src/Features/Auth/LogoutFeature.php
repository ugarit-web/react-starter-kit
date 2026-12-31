<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Features\Auth;

use Heritage\Features\Feature;
use Heritage\Http\Request;
use Heritage\Outcomes\Outcome;
use Heritage\Parcels\Parcel;
use Ugarit\Artifacts\Authentication\Capabilities\Auth\InvalidateUserSessionCapability;
use Ugarit\Artifacts\Authentication\Parcels\Auth\LogoutParcel;

/**
 * Class LogoutFeature
 *
 * Feature workflow orchestrating user logout: terminates active sessions,
 * regenerates CSRF tokens, and records audit trail via atomic capabilities.
 */
class LogoutFeature extends Feature
{
    /**
     * Initialize the feature with the session invalidation capability.
     *
     * @param InvalidateUserSessionCapability $invalidator Capability terminating sessions.
     */
    public function __construct(
        protected InvalidateUserSessionCapability $invalidator,
    ) {}

    /**
     * Execute the logout workflow through atomic capabilities.
     *
     * @param Parcel $data Incoming logout parcel boundary.
     * @return Outcome
     */
    protected function perform(Parcel $data): Outcome
    {
        if (! $data instanceof LogoutParcel) {
            return Outcome::failure();
        }

        return $this->invalidator->handle($data);
    }

    /**
     * Backward-compatible helper terminating the given request's authenticated session.
     *
     * @param Request $request
     * @return void
     */
    public function logout(Request $request): void
    {
        $this->handle(LogoutParcel::fromRequest($request));
    }
}


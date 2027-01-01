<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\Session\Capabilities;

use Heritage\Parcels\Parcel;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Immutable data transfer parcel for starting an authenticated web session
 * and optionally dispatching the framework Registered event.
 */
class StartSessionParcel extends Parcel
{
    /**
     * Create a new StartSessionParcel instance.
     *
     * @param  User  $user  The authenticated user model to log into the session guard.
     * @param  bool  $remember  Whether to issue a persistent remember-me cookie.
     * @param  bool  $fire_registered_event  Whether to dispatch the Registered event prior to login.
     */
    public function __construct(
        public User $user,
        public bool $remember = false,
        public bool $fire_registered_event = false,
    ) {}
}

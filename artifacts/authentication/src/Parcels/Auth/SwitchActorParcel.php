<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\Auth;

use Heritage\Parcels\Parcel;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Typed parcel for switching the authenticated user's active operational Actor in session.
 */
class SwitchActorParcel extends Parcel
{
    /**
     * Create a new SwitchActorParcel instance.
     *
     * @param  User|null  $user  The authenticated human User requesting the context switch.
     * @param  int|null  $actor_id  The target Actor identifier to activate in session.
     */
    public function __construct(
        public ?User $user = null,
        public ?int $actor_id = null,
    ) {}
}

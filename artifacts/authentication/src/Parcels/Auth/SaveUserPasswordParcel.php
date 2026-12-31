<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\Auth;

use Heritage\Parcels\Parcel;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Parcel carrying user reference and raw password for central password governance.
 */
class SaveUserPasswordParcel extends Parcel
{
    /**
     * Create a new SaveUserPasswordParcel instance.
     *
     * @param User|null $user The target user entity model
     * @param string|null $password The raw password string to establish
     */
    public function __construct(
        public ?User $user = null,
        public ?string $password = null,
    ) {}
}

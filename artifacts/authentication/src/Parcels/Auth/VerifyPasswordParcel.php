<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\Auth;

use Heritage\Parcels\Parcel;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Class VerifyPasswordParcel
 *
 * Typed parcel transporting password authentication verification parameters.
 */
class VerifyPasswordParcel extends Parcel
{
    /**
     * Initialize the parcel with verification context.
     *
     * @param User|null $user Target user being authenticated.
     * @param string $password Candidate plain-text password to verify.
     * @param string|null $ip_address Client remote IP address for audit and throttling.
     * @param string|null $user_agent Client HTTP User-Agent string.
     */
    public function __construct(
        public ?User $user = null,
        public string $password = '',
        public ?string $ip_address = null,
        public ?string $user_agent = null,
    ) {}
}

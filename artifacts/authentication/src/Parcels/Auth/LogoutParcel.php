<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\Auth;

use Heritage\Http\Request;
use Heritage\Parcels\Parcel;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Class LogoutParcel
 *
 * Structured data envelope transporting user context and HTTP request metadata for session termination.
 */
class LogoutParcel extends Parcel
{
    /**
     * Create a new LogoutParcel instance.
     *
     * @param User|null $user The authenticated user being logged out.
     * @param string|null $ip_address Client IP address.
     * @param string|null $user_agent Client browser user agent.
     * @param Request|null $request Active HTTP request instance for session termination.
     */
    public function __construct(
        public ?User $user = null,
        public ?string $ip_address = null,
        public ?string $user_agent = null,
        public ?Request $request = null,
    ) {}

    /**
     * Create a LogoutParcel instance from an active HTTP request.
     *
     * @param Request $request
     * @return static
     */
    public static function fromRequest(Request $request): static
    {
        return new static(
            user: $request->user(),
            ip_address: $request->ip(),
            user_agent: $request->userAgent(),
            request: $request,
        );
    }
}

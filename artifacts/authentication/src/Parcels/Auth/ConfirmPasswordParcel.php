<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\Auth;

use Heritage\Parcels\Parcel;
use Ugarit\Artifacts\Users\Models\User;

/**
 * Structured data envelope for transporting typed payloads.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class ConfirmPasswordParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  string|null  $password  The plain password to verify.
     * @param  int|null  $user_id  The user entity identifier.
     * @param  User|null  $user  Optional pre-resolved user model instance.
     * @param  string|null  $ip_address  Client IP address.
     * @param  string|null  $user_agent  Client browser user agent string.
     */
    public function __construct(
        public ?string $password = null,
        public ?int $user_id = null,
        public ?User $user = null,
        public ?string $ip_address = null,
        public ?string $user_agent = null,
    ) {}

    /**
     * Create a new ConfirmPasswordParcel from array data.
     *
     * @param array<string, mixed> $data
     * @return static
     */
    public static function fromArray(array $data): static
    {
        return new static(
            password: isset($data['password']) ? (string) $data['password'] : null,
            user_id: isset($data['user_id']) ? (int) $data['user_id'] : null,
            user: isset($data['user']) && $data['user'] instanceof User ? $data['user'] : null,
            ip_address: isset($data['ip_address']) ? (string) $data['ip_address'] : null,
            user_agent: isset($data['user_agent']) ? (string) $data['user_agent'] : null,
        );
    }

    /**
     * Create a new ConfirmPasswordParcel from an HTTP request.
     *
     * @param mixed $request
     * @return static
     */
    public static function fromRequest(mixed $request): static
    {
        return new static(
            password: (string) $request->input('password'),
            user_id: $request->user()?->getAuthIdentifier(),
            user: $request->user(),
            ip_address: method_exists($request, 'ip') ? $request->ip() : null,
            user_agent: method_exists($request, 'userAgent') ? $request->userAgent() : null,
        );
    }
}

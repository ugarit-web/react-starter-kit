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
class ResetPasswordParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  string|null  $token  The reset token string.
     * @param  string|null  $email  The account email identifier.
     * @param  string|null  $password  The plain new password.
     * @param  string|null  $password_confirmation  The plain password confirmation.
     * @param  string|null  $ip_address  Client IP address.
     * @param  string|null  $user_agent  Client browser user agent string.
     * @param  User|null  $user  Optional pre-resolved user model instance.
     */
    public function __construct(
        public ?string $token = null,
        public ?string $email = null,
        public ?string $password = null,
        public ?string $password_confirmation = null,
        public ?string $ip_address = null,
        public ?string $user_agent = null,
        public ?User $user = null,
    ) {}

    /**
     * Create a new ResetPasswordParcel from array data.
     *
     * @param array<string, mixed> $data
     * @return static
     */
    public static function fromArray(array $data): static
    {
        return new static(
            token: isset($data['token']) ? (string) $data['token'] : null,
            email: isset($data['email']) ? (string) $data['email'] : null,
            password: isset($data['password']) ? (string) $data['password'] : null,
            password_confirmation: isset($data['password_confirmation']) ? (string) $data['password_confirmation'] : null,
            ip_address: isset($data['ip_address']) ? (string) $data['ip_address'] : null,
            user_agent: isset($data['user_agent']) ? (string) $data['user_agent'] : null,
        );
    }

    /**
     * Create a new ResetPasswordParcel from an HTTP request.
     *
     * @param mixed $request
     * @return static
     */
    public static function fromRequest(mixed $request): static
    {
        return static::fromArray([
            ...$request->all(),
            'ip_address' => method_exists($request, 'ip') ? $request->ip() : null,
            'user_agent' => method_exists($request, 'userAgent') ? $request->userAgent() : null,
        ]);
    }
}

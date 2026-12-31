<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\Auth;

use Heritage\Parcels\Parcel;

/**
 * Structured data envelope for transporting typed payloads.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class RegisterParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  string|null  $username  The username.
     * @param  string|null  $name  The name.
     * @param  string|null  $email  The email.
     * @param  string|null  $phone  The phone.
     * @param  string|null  $password  The password.
     * @param  string|null  $password_confirmation  The password confirmation.
     * @param  string|null  $ip_address  The ip address.
     * @param  string|null  $user_agent  The user agent.
     */
    public function __construct(
        public ?string $username = null,
        public ?string $name = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $password = null,
        public ?string $password_confirmation = null,
        public ?string $ip_address = null,
        public ?string $user_agent = null,
    ) {}

    /**
     * Create a new RegisterParcel from array data.
     *
     * @param array<string, mixed> $data
     * @return static
     */
    public static function fromArray(array $data): static
    {
        $email = (string) ($data['email'] ?? '');
        $name = isset($data['name']) ? (string) $data['name'] : null;
        $username = isset($data['username']) ? (string) $data['username'] : null;

        if (empty($username)) {
            $base = ! empty($name) ? \Heritage\Support\Str::slug($name, '_') : explode('@', $email)[0];
            $username = strtolower((string) preg_replace('/[^a-zA-Z0-9_]/', '', $base));
        }

        return new static(
            username: $username,
            name: $name,
            email: $email,
            phone: isset($data['phone']) ? (string) $data['phone'] : null,
            password: isset($data['password']) ? (string) $data['password'] : null,
            password_confirmation: isset($data['password_confirmation']) ? (string) $data['password_confirmation'] : null,
            ip_address: isset($data['ip_address']) ? (string) $data['ip_address'] : null,
            user_agent: isset($data['user_agent']) ? (string) $data['user_agent'] : null,
        );
    }

    /**
     * Create a new RegisterParcel from an HTTP request.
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

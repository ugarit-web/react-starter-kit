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
class ForgotPasswordParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  string|null  $identifier  The identifier.
     * @param  string|null  $ip_address  The ip address.
     * @param  string|null  $user_agent  The user agent.
     */
    public function __construct(
        public ?string $identifier = null,
        public ?string $ip_address = null,
        public ?string $user_agent = null,
    ) {}

    /**
     * Create a new ForgotPasswordParcel from array data.
     *
     * @param array<string, mixed> $data
     * @return static
     */
    public static function fromArray(array $data): static
    {
        return new static(
            identifier: (string) ($data['identifier'] ?? $data['email'] ?? $data['username'] ?? ''),
            ip_address: isset($data['ip_address']) ? (string) $data['ip_address'] : null,
            user_agent: isset($data['user_agent']) ? (string) $data['user_agent'] : null,
        );
    }

    /**
     * Create a new ForgotPasswordParcel from an HTTP request.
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

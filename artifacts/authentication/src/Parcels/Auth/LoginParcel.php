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
class LoginParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  string|null  $identifier  The identifier.
     * @param  string|null  $password  The password.
     * @param  bool|null  $remember  The remember.
     * @param  string|null  $ip_address  The ip address.
     * @param  string|null  $user_agent  The user agent.
     * @param  int|null  $context_entity_id  Optional target organization entity ID to act within.
     */
    public function __construct(
        public ?string $identifier = null,
        public ?string $password = null,
        public ?bool $remember = false,
        public ?string $ip_address = null,
        public ?string $user_agent = null,
        public ?int $context_entity_id = null,
    ) {}

    /**
     * Create a new LoginParcel from an HTTP request.
     *
     * @param mixed $request
     * @return static
     */
    public static function fromRequest(mixed $request): static
    {
        $identifier = $request->input('identifier') ?? $request->input('email') ?? $request->input('username');
        $contextId = $request->input('context_entity_id');

        return new static(
            identifier: $identifier !== null ? (string) $identifier : null,
            password: $request->input('password') !== null ? (string) $request->input('password') : null,
            remember: (bool) $request->boolean('remember'),
            ip_address: method_exists($request, 'ip') ? $request->ip() : null,
            user_agent: method_exists($request, 'userAgent') ? $request->userAgent() : null,
            context_entity_id: is_numeric($contextId) ? (int) $contextId : null,
        );
    }
}

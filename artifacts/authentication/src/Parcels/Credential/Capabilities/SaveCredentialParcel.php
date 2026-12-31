<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\Credential\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * The Credential attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SaveCredentialParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  int|null  $user_id  The user_id column.
     * @param  int|null  $credential_type_id  The credential_type_id column.
     * @param  string|null  $identifier  The identifier column.
     * @param  string|null  $secret  The secret column.
     * @param  bool|null  $is_active  The is_active column.
     * @param  string|null  $expires_at  The expires_at column.
     * @param  string|null  $last_used_at  The last_used_at column.
     */
    public function __construct(
        public ?int $id = null,
        public ?int $user_id = null,
        public ?int $credential_type_id = null,
        public ?string $identifier = null,
        public ?string $secret = null,
        public ?bool $is_active = null,
        public ?string $expires_at = null,
        public ?string $last_used_at = null,
    ) {}
}

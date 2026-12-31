<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\PersonalAccessToken\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * The PersonalAccessToken attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SavePersonalAccessTokenParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  string|null  $tokenable_type  The tokenable_type column.
     * @param  int|null  $tokenable_id  The tokenable_id column.
     * @param  string|null  $name  The name column.
     * @param  string|null  $token  The token column.
     * @param  string|null  $abilities  The abilities column.
     * @param  string|null  $last_used_at  The last_used_at column.
     * @param  string|null  $expires_at  The expires_at column.
     */
    public function __construct(
        public ?int $id = null,
        public ?string $tokenable_type = null,
        public ?int $tokenable_id = null,
        public ?string $name = null,
        public ?string $token = null,
        public ?string $abilities = null,
        public ?string $last_used_at = null,
        public ?string $expires_at = null,
    ) {}
}

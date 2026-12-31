<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Parcels\Password\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * The Password attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SavePasswordParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  int|null  $user_id  The user_id column.
     * @param  string|null  $hash  The hash column.
     * @param  string|null  $algorithm  The algorithm column.
     * @param  bool|null  $is_current  The is_current column.
     * @param  string|null  $status  The status column.
     * @param  int|null  $failed_attempts  The failed_attempts column.
     * @param  string|null  $locked_until  The locked_until column.
     * @param  string|null  $expires_at  The expires_at column.
     * @param  string|null  $password_changed_at  The password_changed_at column.
     */
    public function __construct(
        public ?int $id = null,
        public ?int $user_id = null,
        public ?string $hash = null,
        public ?string $algorithm = null,
        public ?bool $is_current = null,
        public ?string $status = null,
        public ?int $failed_attempts = null,
        public ?string $locked_until = null,
        public ?string $expires_at = null,
        public ?string $password_changed_at = null,
    ) {}
}

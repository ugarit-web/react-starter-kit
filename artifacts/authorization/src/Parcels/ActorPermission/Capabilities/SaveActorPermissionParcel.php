<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Parcels\ActorPermission\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * The ActorPermission attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SaveActorPermissionParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  int|null  $actor_id  The actor_id column.
     * @param  int|null  $permission_id  The permission_id column.
     * @param  int|null  $context_id  The context_id column.
     * @param  bool|null  $is_granted  The is_granted column.
     * @param  string|null  $expires_at  The expires_at column.
     */
    public function __construct(
        public ?int $id = null,
        public ?int $actor_id = null,
        public ?int $permission_id = null,
        public ?int $context_id = null,
        public ?bool $is_granted = null,
        public ?string $expires_at = null,
    ) {}
}

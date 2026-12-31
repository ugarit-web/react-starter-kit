<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Parcels\RolePermission\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * The RolePermission attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SaveRolePermissionParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  int|null  $role_id  The role_id column.
     * @param  int|null  $permission_id  The permission_id column.
     */
    public function __construct(
        public ?int $id = null,
        public ?int $role_id = null,
        public ?int $permission_id = null,
    ) {}
}

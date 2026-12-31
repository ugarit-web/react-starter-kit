<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Parcels\Permission\Features;

use Heritage\Parcels\Parcel;

/**
 * The Permission attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SavePermissionParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  string|null  $name  The name column.
     * @param  string|null  $artifact  The artifact column.
     * @param  string|null  $resource  The resource column.
     * @param  string|null  $action  The action column.
     * @param  array|null  $translations  Translated attributes keyed by locale code (["ar" => ["name" => ...]]).
     */
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $artifact = null,
        public ?string $resource = null,
        public ?string $action = null,
        public ?array $translations = null,
    ) {}
}

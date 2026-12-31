<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Parcels\Role\Features;

use Heritage\Parcels\Parcel;

/**
 * The Role attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SaveRoleParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  string|null  $name  The name column.
     * @param  string|null  $slug  The slug column.
     * @param  string|null  $scope  The scope column.
     * @param  bool|null  $is_system  The is_system column.
     * @param  array|null  $translations  Translated attributes keyed by locale code (["ar" => ["name" => ...]]).
     */
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $slug = null,
        public ?string $scope = null,
        public ?bool $is_system = null,
        public ?array $translations = null,
    ) {}
}

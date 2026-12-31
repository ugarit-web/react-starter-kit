<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Parcels\Group\Features;

use Heritage\Parcels\Parcel;

/**
 * The Group attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SaveGroupParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  string|null  $slug  The slug column.
     * @param  bool|null  $active  The active column.
     * @param  array|null  $translations  Translated attributes keyed by locale code (["ar" => ["name" => ...]]).
     */
    public function __construct(
        public ?int $id = null,
        public ?string $slug = null,
        public ?bool $active = null,
        public ?array $translations = null,
    ) {}
}

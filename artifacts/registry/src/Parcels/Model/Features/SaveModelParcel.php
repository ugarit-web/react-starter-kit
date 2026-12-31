<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Parcels\Model\Features;

use Heritage\Parcels\Parcel;

/**
 * The Model attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SaveModelParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  int|null  $artifact_id  The artifact_id column.
     * @param  string|null  $name  The name column.
     * @param  string|null  $class_path  The class_path column.
     * @param  bool|null  $is_active  The is_active column.
     * @param  array|null  $translations  Translated attributes keyed by locale code (["ar" => ["name" => ...]]).
     */
    public function __construct(
        public ?int $id = null,
        public ?int $artifact_id = null,
        public ?string $name = null,
        public ?string $class_path = null,
        public ?bool $is_active = null,
        public ?array $translations = null,
    ) {}
}

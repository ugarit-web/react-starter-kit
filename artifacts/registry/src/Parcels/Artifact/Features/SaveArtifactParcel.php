<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Parcels\Artifact\Features;

use Heritage\Parcels\Parcel;

/**
 * The Artifact attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SaveArtifactParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  string|null  $slug  The slug column.
     * @param  string|null  $artifact_type  The artifact_type column.
     * @param  string|null  $version  The version column.
     * @param  bool|null  $is_enabled  The is_enabled column.
     * @param  array|null  $translations  Translated attributes keyed by locale code (["ar" => ["name" => ...]]).
     */
    public function __construct(
        public ?int $id = null,
        public ?string $slug = null,
        public ?string $artifact_type = null,
        public ?string $version = null,
        public ?bool $is_enabled = null,
        public ?array $translations = null,
    ) {}
}

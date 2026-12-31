<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Parcels\Classification\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * The Classification attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SaveClassificationParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  bool|null  $active  The active column.
     */
    public function __construct(
        public ?int $id = null,
        public ?bool $active = null,
    ) {}
}

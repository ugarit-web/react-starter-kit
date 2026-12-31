<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Parcels\Entity\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * The Entity attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SaveEntityParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  int|null  $entity_type_id  The entity_type_id column.
     * @param  string|null  $status  The status column.
     */
    public function __construct(
        public ?int $id = null,
        public ?int $entity_type_id = null,
        public ?string $status = null,
    ) {}
}

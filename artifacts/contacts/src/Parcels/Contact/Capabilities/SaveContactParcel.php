<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Contacts\Parcels\Contact\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * The Contact attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SaveContactParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  int|null  $entity_id  The entity_id column.
     * @param  int|null  $contact_type_id  The contact_type_id column.
     * @param  string|null  $contact_value  The contact_value column.
     * @param  bool|null  $is_primary  The is_primary column.
     * @param  bool|null  $is_verified  The is_verified column.
     */
    public function __construct(
        public ?int $id = null,
        public ?int $entity_id = null,
        public ?int $contact_type_id = null,
        public ?string $contact_value = null,
        public ?bool $is_primary = null,
        public ?bool $is_verified = null,
    ) {}
}

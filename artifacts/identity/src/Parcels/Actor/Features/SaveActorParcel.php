<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Parcels\Actor\Features;

use Heritage\Parcels\Parcel;

/**
 * The Actor attributes to save: an attached model is updated, otherwise one is created.
 *
 * Built with fromArray()/fromRequest(), the parcel remembers which keys were provided:
 * toAttributes() returns only those, so a key sent as null clears its column while an
 * omitted key leaves it untouched.
 */
class SaveActorParcel extends Parcel
{
    /**
     * Create a new Parcel instance.
     *
     * @param  int|null  $id  The record identifier.
     * @param  int|null  $entity_id  The entity_id column.
     * @param  int|null  $context_id  The context_id column.
     * @param  int|null  $actor_type_id  The actor_type_id column.
     * @param  bool|null  $is_active  The is_active column.
     * @param  array|null  $translations  Translated attributes keyed by locale code (["ar" => ["name" => ...]]).
     */
    public function __construct(
        public ?int $id = null,
        public ?int $entity_id = null,
        public ?int $context_id = null,
        public ?int $actor_type_id = null,
        public ?bool $is_active = null,
        public ?array $translations = null,
    ) {}
}

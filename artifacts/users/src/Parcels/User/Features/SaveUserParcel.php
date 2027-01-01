<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Parcels\User\Features;

use Heritage\Parcels\Parcel;

/**
 * Immutable workflow parcel for orchestrating User creation/update alongside
 * localized user_translations rows inside SaveUserFeature.
 */
class SaveUserParcel extends Parcel
{
    /**
     * Create a new feature-level SaveUserParcel instance.
     *
     * @param  int|null  $entity_id  The owning unified entity identifier.
     * @param  string  $username  Unique username identifier for the user account.
     * @param  array<int, array{name: string, bio?: string|null}>  $translations  Translation rows keyed by locale_id.
     */
    public function __construct(
        public ?int $entity_id,
        public string $username,
        public array $translations = [],
    ) {}
}

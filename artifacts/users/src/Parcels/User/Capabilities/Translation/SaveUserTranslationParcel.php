<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Parcels\User\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Immutable data transfer parcel for persisting a single localized UserTranslation row.
 */
class SaveUserTranslationParcel extends Parcel
{
    /**
     * Create a new SaveUserTranslationParcel instance.
     *
     * @param  int  $user_id  The owning user's entity_id primary key.
     * @param  int  $locale_id  The target locale identifier in the locales table.
     * @param  string  $name  The localized display name for the user.
     * @param  string|null  $bio  Optional localized biography text.
     */
    public function __construct(
        public int $user_id,
        public int $locale_id,
        public string $name,
        public ?string $bio = null,
    ) {}
}

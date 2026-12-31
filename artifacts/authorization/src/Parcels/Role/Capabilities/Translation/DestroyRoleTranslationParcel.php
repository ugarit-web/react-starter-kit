<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when deleting the translation of a Role.
 *
 * Addressed by an attached translation model, or by role_id + locale code.
 */
class DestroyRoleTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $role_id  The translated role.
     * @param  string|null  $locale  Locale code ("ar", "en").
     */
    public function __construct(
        public ?int $role_id = null,
        public ?string $locale = null,
    ) {}
}

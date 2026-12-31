<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when saving the translation of a Role for one locale.
 *
 * Addressed by an attached translation model, or by role_id + locale code.
 */
class SaveRoleTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $role_id  The translated role.
     * @param  string|null  $locale  Locale code ("ar", "en").
     * @param  string|null  $display_name  Translated display name.
     * @param  string|null  $description  Translated description.
     */
    public function __construct(
        public ?int $role_id = null,
        public ?string $locale = null,
        public ?string $display_name = null,
        public ?string $description = null,
    ) {}
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when saving the translation of a Permission for one locale.
 *
 * Addressed by an attached translation model, or by permission_id + locale code.
 */
class SavePermissionTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $permission_id  The translated permission.
     * @param  string|null  $locale  Locale code ("ar", "en").
     * @param  string|null  $display_name  Translated display name.
     * @param  string|null  $description  Translated description.
     */
    public function __construct(
        public ?int $permission_id = null,
        public ?string $locale = null,
        public ?string $display_name = null,
        public ?string $description = null,
    ) {}
}

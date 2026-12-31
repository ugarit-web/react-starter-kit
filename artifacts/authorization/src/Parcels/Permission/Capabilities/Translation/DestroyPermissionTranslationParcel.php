<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when deleting the translation of a Permission.
 *
 * Addressed by an attached translation model, or by permission_id + locale code.
 */
class DestroyPermissionTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $permission_id  The translated permission.
     * @param  string|null  $locale  Locale code ("ar", "en").
     */
    public function __construct(
        public ?int $permission_id = null,
        public ?string $locale = null,
    ) {}
}

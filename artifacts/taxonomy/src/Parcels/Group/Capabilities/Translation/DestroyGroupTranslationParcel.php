<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when deleting the translation of a Group.
 *
 * Addressed by an attached translation model, or by group_id + locale code.
 */
class DestroyGroupTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $group_id  The translated group.
     * @param  string|null  $locale  Locale code ("ar", "en").
     */
    public function __construct(
        public ?int $group_id = null,
        public ?string $locale = null,
    ) {}
}

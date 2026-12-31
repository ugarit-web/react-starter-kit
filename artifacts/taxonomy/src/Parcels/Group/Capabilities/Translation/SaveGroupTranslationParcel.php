<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when saving the translation of a Group for one locale.
 *
 * Addressed by an attached translation model, or by group_id + locale code.
 */
class SaveGroupTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $group_id  The translated group.
     * @param  string|null  $locale  Locale code ("ar", "en").
     * @param  string|null  $name  Translated name.
     */
    public function __construct(
        public ?int $group_id = null,
        public ?string $locale = null,
        public ?string $name = null,
    ) {}
}

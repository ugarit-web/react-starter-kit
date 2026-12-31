<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when saving the translation of a Type for one locale.
 *
 * Addressed by an attached translation model, or by type_id + locale code.
 */
class SaveTypeTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $type_id  The translated type.
     * @param  string|null  $locale  Locale code ("ar", "en").
     * @param  string|null  $name  Translated name.
     * @param  string|null  $description  Translated description.
     */
    public function __construct(
        public ?int $type_id = null,
        public ?string $locale = null,
        public ?string $name = null,
        public ?string $description = null,
    ) {}
}

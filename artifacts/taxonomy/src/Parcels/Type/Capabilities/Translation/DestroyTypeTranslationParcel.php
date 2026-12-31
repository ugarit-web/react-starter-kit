<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when deleting the translation of a Type.
 *
 * Addressed by an attached translation model, or by type_id + locale code.
 */
class DestroyTypeTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $type_id  The translated type.
     * @param  string|null  $locale  Locale code ("ar", "en").
     */
    public function __construct(
        public ?int $type_id = null,
        public ?string $locale = null,
    ) {}
}

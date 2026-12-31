<?php

namespace Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when creating or updating the translation of a Branch for one locale.
 *
 * A new translation is addressed by branch_id + locale code (an existing one for that
 * locale is updated); an attached translation model is updated in place.
 */
class SaveBranchTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param int|null $branch_id Parent branch reference.
     * @param string|null $locale Locale code ("ar", "en").
     * @param string|null $name Localized name value.
     */
    public function __construct(
        public ?int $branch_id = null,
        public ?string $locale = null,
        public ?string $name = null,
    ) {}
}

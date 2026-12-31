<?php

namespace Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when deleting the translation of a Branch.
 *
 * Addressed by an attached translation model, or by branch_id + locale code.
 */
class DestroyBranchTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param int|null $branch_id Parent branch reference.
     * @param string|null $locale Locale code ("ar", "en").
     */
    public function __construct(
        public ?int $branch_id = null,
        public ?string $locale = null,
    ) {}
}

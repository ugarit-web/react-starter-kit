<?php

namespace Ugarit\Artifacts\Company\Parcels\Branch\Capabilities;

use Heritage\Parcels\Parcel;

/**
 * Parcel used as the input boundary for saving a Branch via SaveBranchCapability.
 *
 * Supports both create and update operations depending on
 * whether a model is attached. Carries the branch's own columns only: translations
 * are saved by the BranchTranslation capabilities (see SaveBranchFeature).
 */
class SaveBranchParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param int|null $id Existing branch ID (null when creating).
     * @param string $slug URL-friendly unique identifier.
     * @param string|null $name Name in the current locale, returned after saving.
     * @param bool $active Indicates whether the branch is enabled.
     */
    public function __construct(
        public ?int $id = null,
        public string $slug = '',
        public ?string $name = null,
        public bool $active = true,
        public ?string $created_at = null,
        public ?string $updated_at = null,
    ) {}
}

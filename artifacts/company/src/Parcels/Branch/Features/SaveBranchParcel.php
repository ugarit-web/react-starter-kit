<?php

namespace Ugarit\Artifacts\Company\Parcels\Branch\Features;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when coordinating the complete creation or update of a Branch with translations.
 *
 * Carries normalized data into the Feature workflow orchestrator.
 */
class SaveBranchParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param int|null $id Existing branch ID (null when creating).
     * @param array<string, array<string, mixed>|null>|null $translations Keyed by locale code
     *        (['ar' => ['name' => ...], 'en' => null]); a null locale is deleted.
     * @param string $slug URL-friendly unique identifier.
     * @param bool $active Indicates whether the branch is enabled.
     */
    public function __construct(
        public ?int $id = null,
        public ?array $translations = null,
        public string $slug = '',
        public bool $active = true,
    ) {}
}

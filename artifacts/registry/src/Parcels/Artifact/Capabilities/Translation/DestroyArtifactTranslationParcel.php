<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when deleting the translation of a Artifact.
 *
 * Addressed by an attached translation model, or by artifact_id + locale code.
 */
class DestroyArtifactTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $artifact_id  The translated artifact.
     * @param  string|null  $locale  Locale code ("ar", "en").
     */
    public function __construct(
        public ?int $artifact_id = null,
        public ?string $locale = null,
    ) {}
}

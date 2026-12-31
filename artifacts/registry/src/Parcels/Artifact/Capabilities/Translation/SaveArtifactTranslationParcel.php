<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when saving the translation of a Artifact for one locale.
 *
 * Addressed by an attached translation model, or by artifact_id + locale code.
 */
class SaveArtifactTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $artifact_id  The translated artifact.
     * @param  string|null  $locale  Locale code ("ar", "en").
     * @param  string|null  $name  Translated name.
     * @param  string|null  $description  Translated description.
     */
    public function __construct(
        public ?int $artifact_id = null,
        public ?string $locale = null,
        public ?string $name = null,
        public ?string $description = null,
    ) {}
}

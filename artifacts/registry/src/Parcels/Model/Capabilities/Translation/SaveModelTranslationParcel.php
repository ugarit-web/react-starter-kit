<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when saving the translation of a Model for one locale.
 *
 * Addressed by an attached translation model, or by model_id + locale code.
 */
class SaveModelTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $model_id  The translated model.
     * @param  string|null  $locale  Locale code ("ar", "en").
     * @param  string|null  $display_name  Translated display name.
     * @param  string|null  $description  Translated description.
     */
    public function __construct(
        public ?int $model_id = null,
        public ?string $locale = null,
        public ?string $display_name = null,
        public ?string $description = null,
    ) {}
}

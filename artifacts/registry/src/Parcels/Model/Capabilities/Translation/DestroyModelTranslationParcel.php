<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when deleting the translation of a Model.
 *
 * Addressed by an attached translation model, or by model_id + locale code.
 */
class DestroyModelTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $model_id  The translated model.
     * @param  string|null  $locale  Locale code ("ar", "en").
     */
    public function __construct(
        public ?int $model_id = null,
        public ?string $locale = null,
    ) {}
}

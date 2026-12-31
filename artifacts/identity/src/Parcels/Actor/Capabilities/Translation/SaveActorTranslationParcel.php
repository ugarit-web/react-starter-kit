<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when saving the translation of a Actor for one locale.
 *
 * Addressed by an attached translation model, or by actor_id + locale code.
 */
class SaveActorTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $actor_id  The translated actor.
     * @param  string|null  $locale  Locale code ("ar", "en").
     * @param  string|null  $display_name  Translated display name.
     * @param  string|null  $bio  Translated bio.
     */
    public function __construct(
        public ?int $actor_id = null,
        public ?string $locale = null,
        public ?string $display_name = null,
        public ?string $bio = null,
    ) {}
}

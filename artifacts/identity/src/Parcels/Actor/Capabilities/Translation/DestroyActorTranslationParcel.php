<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\Translation;

use Heritage\Parcels\Parcel;

/**
 * Parcel used when deleting the translation of a Actor.
 *
 * Addressed by an attached translation model, or by actor_id + locale code.
 */
class DestroyActorTranslationParcel extends Parcel
{
    /**
     * Create a new parcel instance.
     *
     * @param  int|null  $actor_id  The translated actor.
     * @param  string|null  $locale  Locale code ("ar", "en").
     */
    public function __construct(
        public ?int $actor_id = null,
        public ?string $locale = null,
    ) {}
}

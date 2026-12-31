<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Capabilities\Actor\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Identity\Contracts\Repositories\Actor\ActorTranslationRepositoryInterface;
use Ugarit\Artifacts\Identity\Enums\Actor\Capabilities\Translation\SaveActorTranslationResult;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Identity\Outcomes\Actor\ActorOutcome;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\Translation\SaveActorTranslationParcel;

/**
 * Creates or updates the translation of a Actor for one locale.
 *
 * A parcel without an attached model is addressed by actor_id + locale code: the
 * translation of that locale is created, or updated when it exists.
 */
#[Authorize('translate', Actor::class)]
class SaveActorTranslationCapability extends Capability
{
    /**
     * @param  ActorTranslationRepositoryInterface  $translations  Actor translation data access.
     */
    public function __construct(protected ActorTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Persist a translation row.
     *
     * @param  SaveActorTranslationParcel  $data  The translated values, addressed by attached model or actor_id + locale.
     * @return Outcome Successful outcome carrying the saved translation.
     */
    protected function perform(SaveActorTranslationParcel $data): Outcome
    {
        return ActorOutcome::fromResult(SaveActorTranslationResult::SUCCESS, $this->translations->save($data));
    }

    /**
     * Build the outcome returned when perform() throws (an unknown locale included).
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return ActorOutcome::fromResult(SaveActorTranslationResult::FAILED);
    }
}

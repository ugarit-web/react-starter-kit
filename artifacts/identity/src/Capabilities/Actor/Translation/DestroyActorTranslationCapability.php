<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Capabilities\Actor\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use InvalidArgumentException;
use Throwable;
use Ugarit\Artifacts\Identity\Contracts\Repositories\Actor\ActorTranslationRepositoryInterface;
use Ugarit\Artifacts\Identity\Enums\Actor\Capabilities\Translation\DestroyActorTranslationResult;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Identity\Outcomes\Actor\ActorOutcome;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\Translation\DestroyActorTranslationParcel;

/**
 * Deletes the translation of a Actor: an attached translation model, or the
 * translation of actor_id + locale code.
 */
#[Authorize('translate', Actor::class)]
class DestroyActorTranslationCapability extends Capability
{
    /**
     * @param  ActorTranslationRepositoryInterface  $translations  Actor translation data access.
     */
    public function __construct(protected ActorTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Delete a translation row.
     *
     * @param  DestroyActorTranslationParcel  $data  The attached translation model, or actor_id + locale.
     * @return Outcome Successful outcome, also when the locale had no translation.
     *
     * @throws InvalidArgumentException When the parcel addresses no translation (reported, then failed()).
     */
    protected function perform(DestroyActorTranslationParcel $data): Outcome
    {
        if (! $data->getModel() && ($data->actor_id === null || $data->locale === null)) {
            throw new InvalidArgumentException('A translation is addressed by an attached model or by actor_id and locale.');
        }

        // Deleting a locale without a translation is a no-op, not a failure.
        $data->getModel()
            ? $this->translations->destroy($data)
            : $this->translations->destroyForLocale($data->actor_id, $data->locale);

        return ActorOutcome::fromResult(DestroyActorTranslationResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return ActorOutcome::fromResult(DestroyActorTranslationResult::FAILED);
    }
}

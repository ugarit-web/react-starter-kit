<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Features\Actor;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Features\Feature;
use Heritage\Features\Flow\Call;
use Heritage\Features\Flow\FlowState;
use Heritage\Outcomes\Outcome;
use Heritage\Translation\Locales;
use Ugarit\Artifacts\Identity\Capabilities\Actor\SaveActorCapability;
use Ugarit\Artifacts\Identity\Capabilities\Actor\ShowActorCapability;
use Ugarit\Artifacts\Identity\Capabilities\Actor\Translation\DestroyActorTranslationCapability;
use Ugarit\Artifacts\Identity\Capabilities\Actor\Translation\SaveActorTranslationCapability;
use Ugarit\Artifacts\Identity\Enums\Actor\Features\SaveActorResult;
use Ugarit\Artifacts\Identity\Models\Actor;
use Ugarit\Artifacts\Identity\Outcomes\Actor\ActorOutcome;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\SaveActorParcel as SaveActorCapabilityParcel;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\ShowActorParcel;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\Translation\DestroyActorTranslationParcel;
use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\Translation\SaveActorTranslationParcel;
use Ugarit\Artifacts\Identity\Parcels\Actor\Features\SaveActorParcel as SaveActorFeatureParcel;

/**
 * Saves a actor with its translations.
 *
 * Flow, inside one transaction:
 * 1. actor: SaveActorCapability saves the actor's own columns.
 * 2. translations: for each locale of the payload (['ar' => ['display_name' => ...], 'en' => null]),
 *    SaveActorTranslationCapability creates or updates it, DestroyActorTranslationCapability
 *    deletes a locale sent as null. Omitted locales are left untouched.
 * 3. actorWithTranslations: ShowActorCapability loads the saved actor with its translations.
 *
 * Any failed step rolls the whole save back and returns a ActorOutcome with the step's result.
 */
#[Authorize('save', Actor::class)]
class SaveActorFeature extends Feature
{
    /**
     * Save the actor, then each locale of its translations payload, in one transaction.
     *
     * @param  SaveActorFeatureParcel  $data  The validated input; an attached actor is updated.
     * @return Outcome SUCCESS (or SUCCESS_NO_TRANSLATION) with the saved actor; on a failed step, the
     *                 step's result with its reason in `errors` (keyed `translations.{locale}` for a locale).
     */
    protected function perform(SaveActorFeatureParcel $data): Outcome
    {
        return $this->flow(ActorOutcome::class, SaveActorResult::FAILED)
            ->step('actor', SaveActorCapability::class, SaveActorCapabilityParcel::fromParcel($data),
                failWith: SaveActorResult::FAILED_MODEL_SAVE)

            ->each('translations', $data->translations ?? [],
                fn (?array $attributes, string $locale, FlowState $state) => $this->translationCall($state->actor->id, $locale, $attributes),
                errorKey: 'translations.{key}',
                context: fn (FlowState $state, string $locale) => [
                    'entity' => $state->actor->getRouteKey(),
                    'locale' => Locales::resolver()->label($locale),
                ])

            ->step('actorWithTranslations', ShowActorCapability::class,
                fn (FlowState $state) => new ShowActorParcel(id: $state->actor->id))

            ->finish(fn (FlowState $state) => ActorOutcome::fromResult(
                empty($data->translations) ? SaveActorResult::SUCCESS_NO_TRANSLATION : SaveActorResult::SUCCESS,
                $state->actorWithTranslations
            ));
    }

    /**
     * The call saving a locale, or deleting it when sent as null.
     *
     * @param  int  $actorId
     * @param  string  $locale
     * @param  array<string, mixed>|null  $attributes
     * @return Call
     */
    protected function translationCall(int $actorId, string $locale, ?array $attributes): Call
    {
        if ($attributes === null) {
            return Call::to(DestroyActorTranslationCapability::class, new DestroyActorTranslationParcel(actor_id: $actorId, locale: $locale))
                ->failWith(SaveActorResult::FAILED_TRANSLATION_DESTROY);
        }

        return Call::to(SaveActorTranslationCapability::class, SaveActorTranslationParcel::fromArray([...$attributes, 'actor_id' => $actorId, 'locale' => $locale]))
            ->failWith(SaveActorResult::FAILED_TRANSLATION_SAVE);
    }
}

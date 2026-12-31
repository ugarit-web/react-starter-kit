<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Features\Type;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Features\Feature;
use Heritage\Features\Flow\Call;
use Heritage\Features\Flow\FlowState;
use Heritage\Outcomes\Outcome;
use Heritage\Translation\Locales;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\SaveTypeCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\ShowTypeCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\Translation\DestroyTypeTranslationCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\Translation\SaveTypeTranslationCapability;
use Ugarit\Artifacts\Taxonomy\Enums\Type\Features\SaveTypeResult;
use Ugarit\Artifacts\Taxonomy\Models\Type;
use Ugarit\Artifacts\Taxonomy\Outcomes\Type\TypeOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\SaveTypeParcel as SaveTypeCapabilityParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\ShowTypeParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\Translation\DestroyTypeTranslationParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\Translation\SaveTypeTranslationParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Features\SaveTypeParcel as SaveTypeFeatureParcel;

/**
 * Saves a type with its translations.
 *
 * Flow, inside one transaction:
 * 1. type: SaveTypeCapability saves the type's own columns.
 * 2. translations: for each locale of the payload (['ar' => ['name' => ...], 'en' => null]),
 *    SaveTypeTranslationCapability creates or updates it, DestroyTypeTranslationCapability
 *    deletes a locale sent as null. Omitted locales are left untouched.
 * 3. typeWithTranslations: ShowTypeCapability loads the saved type with its translations.
 *
 * Any failed step rolls the whole save back and returns a TypeOutcome with the step's result.
 */
#[Authorize('save', Type::class)]
class SaveTypeFeature extends Feature
{
    /**
     * Save the type, then each locale of its translations payload, in one transaction.
     *
     * @param  SaveTypeFeatureParcel  $data  The validated input; an attached type is updated.
     * @return Outcome SUCCESS (or SUCCESS_NO_TRANSLATION) with the saved type; on a failed step, the
     *                 step's result with its reason in `errors` (keyed `translations.{locale}` for a locale).
     */
    protected function perform(SaveTypeFeatureParcel $data): Outcome
    {
        return $this->flow(TypeOutcome::class, SaveTypeResult::FAILED)
            ->step('type', SaveTypeCapability::class, SaveTypeCapabilityParcel::fromParcel($data),
                failWith: SaveTypeResult::FAILED_MODEL_SAVE)

            ->each('translations', $data->translations ?? [],
                fn (?array $attributes, string $locale, FlowState $state) => $this->translationCall($state->type->id, $locale, $attributes),
                errorKey: 'translations.{key}',
                context: fn (FlowState $state, string $locale) => [
                    'entity' => $state->type->getRouteKey(),
                    'locale' => Locales::resolver()->label($locale),
                ])

            ->step('typeWithTranslations', ShowTypeCapability::class,
                fn (FlowState $state) => new ShowTypeParcel(id: $state->type->id))

            ->finish(fn (FlowState $state) => TypeOutcome::fromResult(
                empty($data->translations) ? SaveTypeResult::SUCCESS_NO_TRANSLATION : SaveTypeResult::SUCCESS,
                $state->typeWithTranslations
            ));
    }

    /**
     * The call saving a locale, or deleting it when sent as null.
     *
     * @param  int  $typeId
     * @param  string  $locale
     * @param  array<string, mixed>|null  $attributes
     * @return Call
     */
    protected function translationCall(int $typeId, string $locale, ?array $attributes): Call
    {
        if ($attributes === null) {
            return Call::to(DestroyTypeTranslationCapability::class, new DestroyTypeTranslationParcel(type_id: $typeId, locale: $locale))
                ->failWith(SaveTypeResult::FAILED_TRANSLATION_DESTROY);
        }

        return Call::to(SaveTypeTranslationCapability::class, SaveTypeTranslationParcel::fromArray([...$attributes, 'type_id' => $typeId, 'locale' => $locale]))
            ->failWith(SaveTypeResult::FAILED_TRANSLATION_SAVE);
    }
}

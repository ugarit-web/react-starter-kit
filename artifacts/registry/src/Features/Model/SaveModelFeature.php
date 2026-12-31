<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Features\Model;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Features\Feature;
use Heritage\Features\Flow\Call;
use Heritage\Features\Flow\FlowState;
use Heritage\Outcomes\Outcome;
use Heritage\Translation\Locales;
use Ugarit\Artifacts\Registry\Capabilities\Model\SaveModelCapability;
use Ugarit\Artifacts\Registry\Capabilities\Model\ShowModelCapability;
use Ugarit\Artifacts\Registry\Capabilities\Model\Translation\DestroyModelTranslationCapability;
use Ugarit\Artifacts\Registry\Capabilities\Model\Translation\SaveModelTranslationCapability;
use Ugarit\Artifacts\Registry\Enums\Model\Features\SaveModelResult;
use Ugarit\Artifacts\Registry\Models\Model;
use Ugarit\Artifacts\Registry\Outcomes\Model\ModelOutcome;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\SaveModelParcel as SaveModelCapabilityParcel;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\ShowModelParcel;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\Translation\DestroyModelTranslationParcel;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\Translation\SaveModelTranslationParcel;
use Ugarit\Artifacts\Registry\Parcels\Model\Features\SaveModelParcel as SaveModelFeatureParcel;

/**
 * Saves a model with its translations.
 *
 * Flow, inside one transaction:
 * 1. model: SaveModelCapability saves the model's own columns.
 * 2. translations: for each locale of the payload (['ar' => ['display_name' => ...], 'en' => null]),
 *    SaveModelTranslationCapability creates or updates it, DestroyModelTranslationCapability
 *    deletes a locale sent as null. Omitted locales are left untouched.
 * 3. modelWithTranslations: ShowModelCapability loads the saved model with its translations.
 *
 * Any failed step rolls the whole save back and returns a ModelOutcome with the step's result.
 */
#[Authorize('save', Model::class)]
class SaveModelFeature extends Feature
{
    /**
     * Save the model, then each locale of its translations payload, in one transaction.
     *
     * @param  SaveModelFeatureParcel  $data  The validated input; an attached model is updated.
     * @return Outcome SUCCESS (or SUCCESS_NO_TRANSLATION) with the saved model; on a failed step, the
     *                 step's result with its reason in `errors` (keyed `translations.{locale}` for a locale).
     */
    protected function perform(SaveModelFeatureParcel $data): Outcome
    {
        return $this->flow(ModelOutcome::class, SaveModelResult::FAILED)
            ->step('model', SaveModelCapability::class, SaveModelCapabilityParcel::fromParcel($data),
                failWith: SaveModelResult::FAILED_MODEL_SAVE)

            ->each('translations', $data->translations ?? [],
                fn (?array $attributes, string $locale, FlowState $state) => $this->translationCall($state->model->id, $locale, $attributes),
                errorKey: 'translations.{key}',
                context: fn (FlowState $state, string $locale) => [
                    'entity' => $state->model->getRouteKey(),
                    'locale' => Locales::resolver()->label($locale),
                ])

            ->step('modelWithTranslations', ShowModelCapability::class,
                fn (FlowState $state) => new ShowModelParcel(id: $state->model->id))

            ->finish(fn (FlowState $state) => ModelOutcome::fromResult(
                empty($data->translations) ? SaveModelResult::SUCCESS_NO_TRANSLATION : SaveModelResult::SUCCESS,
                $state->modelWithTranslations
            ));
    }

    /**
     * The call saving a locale, or deleting it when sent as null.
     *
     * @param  int  $modelId
     * @param  string  $locale
     * @param  array<string, mixed>|null  $attributes
     * @return Call
     */
    protected function translationCall(int $modelId, string $locale, ?array $attributes): Call
    {
        if ($attributes === null) {
            return Call::to(DestroyModelTranslationCapability::class, new DestroyModelTranslationParcel(model_id: $modelId, locale: $locale))
                ->failWith(SaveModelResult::FAILED_TRANSLATION_DESTROY);
        }

        return Call::to(SaveModelTranslationCapability::class, SaveModelTranslationParcel::fromArray([...$attributes, 'model_id' => $modelId, 'locale' => $locale]))
            ->failWith(SaveModelResult::FAILED_TRANSLATION_SAVE);
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Features\Artifact;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Features\Feature;
use Heritage\Features\Flow\Call;
use Heritage\Features\Flow\FlowState;
use Heritage\Outcomes\Outcome;
use Heritage\Translation\Locales;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\SaveArtifactCapability;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\ShowArtifactCapability;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\Translation\DestroyArtifactTranslationCapability;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\Translation\SaveArtifactTranslationCapability;
use Ugarit\Artifacts\Registry\Enums\Artifact\Features\SaveArtifactResult;
use Ugarit\Artifacts\Registry\Models\Artifact;
use Ugarit\Artifacts\Registry\Outcomes\Artifact\ArtifactOutcome;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\SaveArtifactParcel as SaveArtifactCapabilityParcel;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\ShowArtifactParcel;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\Translation\DestroyArtifactTranslationParcel;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\Translation\SaveArtifactTranslationParcel;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Features\SaveArtifactParcel as SaveArtifactFeatureParcel;

/**
 * Saves a artifact with its translations.
 *
 * Flow, inside one transaction:
 * 1. artifact: SaveArtifactCapability saves the artifact's own columns.
 * 2. translations: for each locale of the payload (['ar' => ['name' => ...], 'en' => null]),
 *    SaveArtifactTranslationCapability creates or updates it, DestroyArtifactTranslationCapability
 *    deletes a locale sent as null. Omitted locales are left untouched.
 * 3. artifactWithTranslations: ShowArtifactCapability loads the saved artifact with its translations.
 *
 * Any failed step rolls the whole save back and returns a ArtifactOutcome with the step's result.
 */
#[Authorize('save', Artifact::class)]
class SaveArtifactFeature extends Feature
{
    /**
     * Save the artifact, then each locale of its translations payload, in one transaction.
     *
     * @param  SaveArtifactFeatureParcel  $data  The validated input; an attached artifact is updated.
     * @return Outcome SUCCESS (or SUCCESS_NO_TRANSLATION) with the saved artifact; on a failed step, the
     *                 step's result with its reason in `errors` (keyed `translations.{locale}` for a locale).
     */
    protected function perform(SaveArtifactFeatureParcel $data): Outcome
    {
        return $this->flow(ArtifactOutcome::class, SaveArtifactResult::FAILED)
            ->step('artifact', SaveArtifactCapability::class, SaveArtifactCapabilityParcel::fromParcel($data),
                failWith: SaveArtifactResult::FAILED_MODEL_SAVE)

            ->each('translations', $data->translations ?? [],
                fn (?array $attributes, string $locale, FlowState $state) => $this->translationCall($state->artifact->id, $locale, $attributes),
                errorKey: 'translations.{key}',
                context: fn (FlowState $state, string $locale) => [
                    'entity' => $state->artifact->getRouteKey(),
                    'locale' => Locales::resolver()->label($locale),
                ])

            ->step('artifactWithTranslations', ShowArtifactCapability::class,
                fn (FlowState $state) => new ShowArtifactParcel(id: $state->artifact->id))

            ->finish(fn (FlowState $state) => ArtifactOutcome::fromResult(
                empty($data->translations) ? SaveArtifactResult::SUCCESS_NO_TRANSLATION : SaveArtifactResult::SUCCESS,
                $state->artifactWithTranslations
            ));
    }

    /**
     * The call saving a locale, or deleting it when sent as null.
     *
     * @param  int  $artifactId
     * @param  string  $locale
     * @param  array<string, mixed>|null  $attributes
     * @return Call
     */
    protected function translationCall(int $artifactId, string $locale, ?array $attributes): Call
    {
        if ($attributes === null) {
            return Call::to(DestroyArtifactTranslationCapability::class, new DestroyArtifactTranslationParcel(artifact_id: $artifactId, locale: $locale))
                ->failWith(SaveArtifactResult::FAILED_TRANSLATION_DESTROY);
        }

        return Call::to(SaveArtifactTranslationCapability::class, SaveArtifactTranslationParcel::fromArray([...$attributes, 'artifact_id' => $artifactId, 'locale' => $locale]))
            ->failWith(SaveArtifactResult::FAILED_TRANSLATION_SAVE);
    }
}

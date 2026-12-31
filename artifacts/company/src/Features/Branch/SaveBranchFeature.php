<?php

namespace Ugarit\Artifacts\Company\Features\Branch;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Features\Feature;
use Heritage\Features\Flow\Call;
use Heritage\Features\Flow\FlowState;
use Heritage\Outcomes\Outcome;
use Heritage\Translation\Locales;
use Ugarit\Artifacts\Company\Capabilities\Branch\SaveBranchCapability;
use Ugarit\Artifacts\Company\Capabilities\Branch\ShowBranchCapability;
use Ugarit\Artifacts\Company\Capabilities\Branch\Translation\DestroyBranchTranslationCapability;
use Ugarit\Artifacts\Company\Capabilities\Branch\Translation\SaveBranchTranslationCapability;
use Ugarit\Artifacts\Company\Enums\Branch\Features\SaveBranchResult;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Outcomes\Branch\BranchOutcome;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\SaveBranchParcel as SaveBranchCapabilityParcel;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\ShowBranchParcel;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\Translation\DestroyBranchTranslationParcel;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\Translation\SaveBranchTranslationParcel;
use Ugarit\Artifacts\Company\Parcels\Branch\Features\SaveBranchParcel as SaveBranchFeatureParcel;

/**
 * Feature: Save Branch (with translations).
 *
 * Flow, inside one transaction:
 * 1. branch: SaveBranchCapability saves the branch's own columns.
 * 2. translations: for each locale of the payload (['ar' => ['name' => ...], 'en' => null]),
 *    SaveBranchTranslationCapability creates or updates it, DestroyBranchTranslationCapability
 *    deletes a locale sent as null. Omitted locales are left untouched.
 * 3. branchWithTranslations: ShowBranchCapability loads the saved branch with its translations.
 *
 * Any failed step rolls the whole save back and returns a BranchOutcome with the step's result.
 */
#[Authorize('save', Branch::class)]
class SaveBranchFeature extends Feature
{
    /**
     * Save the branch, then each locale of its translations payload, in one transaction.
     *
     * @param  SaveBranchFeatureParcel  $data  The validated input; an attached branch is updated.
     * @return Outcome SUCCESS (or SUCCESS_NO_TRANSLATION) with the saved branch; on a failed step, the
     *                 step's result with its reason in `errors` (keyed `translations.{locale}` for a locale).
     */
    protected function perform(SaveBranchFeatureParcel $data): Outcome
    {
        return $this->flow(BranchOutcome::class, SaveBranchResult::FAILED)
            ->step('branch', SaveBranchCapability::class, SaveBranchCapabilityParcel::fromParcel($data),
                failWith: SaveBranchResult::FAILED_MODEL_SAVE)

            ->each('translations', $data->translations ?? [],
                fn (?array $attributes, string $locale, FlowState $state) => $this->translationCall($state->branch->id, $locale, $attributes),
                errorKey: 'translations.{key}',
                context: fn (FlowState $state, string $locale) => [
                    'entity' => $state->branch->slug,
                    'locale' => Locales::resolver()->label($locale),
                ])

            ->step('branchWithTranslations', ShowBranchCapability::class,
                fn (FlowState $state) => new ShowBranchParcel(id: $state->branch->id))

            ->finish(fn (FlowState $state) => BranchOutcome::fromResult(
                empty($data->translations) ? SaveBranchResult::SUCCESS_NO_TRANSLATION : SaveBranchResult::SUCCESS,
                $state->branchWithTranslations
            ));
    }

    /**
     * The call saving a locale, or deleting it when sent as null.
     *
     * @param  int  $branchId
     * @param  string  $locale
     * @param  array<string, mixed>|null  $attributes
     * @return Call
     */
    protected function translationCall(int $branchId, string $locale, ?array $attributes): Call
    {
        if ($attributes === null) {
            return Call::to(DestroyBranchTranslationCapability::class, new DestroyBranchTranslationParcel(branch_id: $branchId, locale: $locale))
                ->failWith(SaveBranchResult::FAILED_TRANSLATION_DESTROY);
        }

        return Call::to(SaveBranchTranslationCapability::class, SaveBranchTranslationParcel::fromArray([...$attributes, 'branch_id' => $branchId, 'locale' => $locale]))
            ->failWith(SaveBranchResult::FAILED_TRANSLATION_SAVE);
    }
}

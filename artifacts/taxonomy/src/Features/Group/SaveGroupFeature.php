<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Features\Group;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Features\Feature;
use Heritage\Features\Flow\Call;
use Heritage\Features\Flow\FlowState;
use Heritage\Outcomes\Outcome;
use Heritage\Translation\Locales;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\SaveGroupCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\ShowGroupCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\Translation\DestroyGroupTranslationCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\Translation\SaveGroupTranslationCapability;
use Ugarit\Artifacts\Taxonomy\Enums\Group\Features\SaveGroupResult;
use Ugarit\Artifacts\Taxonomy\Models\Group;
use Ugarit\Artifacts\Taxonomy\Outcomes\Group\GroupOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\SaveGroupParcel as SaveGroupCapabilityParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\ShowGroupParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\Translation\DestroyGroupTranslationParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\Translation\SaveGroupTranslationParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Features\SaveGroupParcel as SaveGroupFeatureParcel;

/**
 * Saves a group with its translations.
 *
 * Flow, inside one transaction:
 * 1. group: SaveGroupCapability saves the group's own columns.
 * 2. translations: for each locale of the payload (['ar' => ['name' => ...], 'en' => null]),
 *    SaveGroupTranslationCapability creates or updates it, DestroyGroupTranslationCapability
 *    deletes a locale sent as null. Omitted locales are left untouched.
 * 3. groupWithTranslations: ShowGroupCapability loads the saved group with its translations.
 *
 * Any failed step rolls the whole save back and returns a GroupOutcome with the step's result.
 */
#[Authorize('save', Group::class)]
class SaveGroupFeature extends Feature
{
    /**
     * Save the group, then each locale of its translations payload, in one transaction.
     *
     * @param  SaveGroupFeatureParcel  $data  The validated input; an attached group is updated.
     * @return Outcome SUCCESS (or SUCCESS_NO_TRANSLATION) with the saved group; on a failed step, the
     *                 step's result with its reason in `errors` (keyed `translations.{locale}` for a locale).
     */
    protected function perform(SaveGroupFeatureParcel $data): Outcome
    {
        return $this->flow(GroupOutcome::class, SaveGroupResult::FAILED)
            ->step('group', SaveGroupCapability::class, SaveGroupCapabilityParcel::fromParcel($data),
                failWith: SaveGroupResult::FAILED_MODEL_SAVE)

            ->each('translations', $data->translations ?? [],
                fn (?array $attributes, string $locale, FlowState $state) => $this->translationCall($state->group->id, $locale, $attributes),
                errorKey: 'translations.{key}',
                context: fn (FlowState $state, string $locale) => [
                    'entity' => $state->group->getRouteKey(),
                    'locale' => Locales::resolver()->label($locale),
                ])

            ->step('groupWithTranslations', ShowGroupCapability::class,
                fn (FlowState $state) => new ShowGroupParcel(id: $state->group->id))

            ->finish(fn (FlowState $state) => GroupOutcome::fromResult(
                empty($data->translations) ? SaveGroupResult::SUCCESS_NO_TRANSLATION : SaveGroupResult::SUCCESS,
                $state->groupWithTranslations
            ));
    }

    /**
     * The call saving a locale, or deleting it when sent as null.
     *
     * @param  int  $groupId
     * @param  string  $locale
     * @param  array<string, mixed>|null  $attributes
     * @return Call
     */
    protected function translationCall(int $groupId, string $locale, ?array $attributes): Call
    {
        if ($attributes === null) {
            return Call::to(DestroyGroupTranslationCapability::class, new DestroyGroupTranslationParcel(group_id: $groupId, locale: $locale))
                ->failWith(SaveGroupResult::FAILED_TRANSLATION_DESTROY);
        }

        return Call::to(SaveGroupTranslationCapability::class, SaveGroupTranslationParcel::fromArray([...$attributes, 'group_id' => $groupId, 'locale' => $locale]))
            ->failWith(SaveGroupResult::FAILED_TRANSLATION_SAVE);
    }
}

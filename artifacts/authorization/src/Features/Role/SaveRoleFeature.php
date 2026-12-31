<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Features\Role;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Features\Feature;
use Heritage\Features\Flow\Call;
use Heritage\Features\Flow\FlowState;
use Heritage\Outcomes\Outcome;
use Heritage\Translation\Locales;
use Ugarit\Artifacts\Authorization\Capabilities\Role\SaveRoleCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Role\ShowRoleCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Role\Translation\DestroyRoleTranslationCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Role\Translation\SaveRoleTranslationCapability;
use Ugarit\Artifacts\Authorization\Enums\Role\Features\SaveRoleResult;
use Ugarit\Artifacts\Authorization\Models\Role;
use Ugarit\Artifacts\Authorization\Outcomes\Role\RoleOutcome;
use Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\SaveRoleParcel as SaveRoleCapabilityParcel;
use Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\ShowRoleParcel;
use Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\Translation\DestroyRoleTranslationParcel;
use Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\Translation\SaveRoleTranslationParcel;
use Ugarit\Artifacts\Authorization\Parcels\Role\Features\SaveRoleParcel as SaveRoleFeatureParcel;

/**
 * Saves a role with its translations.
 *
 * Flow, inside one transaction:
 * 1. role: SaveRoleCapability saves the role's own columns.
 * 2. translations: for each locale of the payload (['ar' => ['display_name' => ...], 'en' => null]),
 *    SaveRoleTranslationCapability creates or updates it, DestroyRoleTranslationCapability
 *    deletes a locale sent as null. Omitted locales are left untouched.
 * 3. roleWithTranslations: ShowRoleCapability loads the saved role with its translations.
 *
 * Any failed step rolls the whole save back and returns a RoleOutcome with the step's result.
 */
#[Authorize('save', Role::class)]
class SaveRoleFeature extends Feature
{
    /**
     * Save the role, then each locale of its translations payload, in one transaction.
     *
     * @param  SaveRoleFeatureParcel  $data  The validated input; an attached role is updated.
     * @return Outcome SUCCESS (or SUCCESS_NO_TRANSLATION) with the saved role; on a failed step, the
     *                 step's result with its reason in `errors` (keyed `translations.{locale}` for a locale).
     */
    protected function perform(SaveRoleFeatureParcel $data): Outcome
    {
        return $this->flow(RoleOutcome::class, SaveRoleResult::FAILED)
            ->step('role', SaveRoleCapability::class, SaveRoleCapabilityParcel::fromParcel($data),
                failWith: SaveRoleResult::FAILED_MODEL_SAVE)

            ->each('translations', $data->translations ?? [],
                fn (?array $attributes, string $locale, FlowState $state) => $this->translationCall($state->role->id, $locale, $attributes),
                errorKey: 'translations.{key}',
                context: fn (FlowState $state, string $locale) => [
                    'entity' => $state->role->getRouteKey(),
                    'locale' => Locales::resolver()->label($locale),
                ])

            ->step('roleWithTranslations', ShowRoleCapability::class,
                fn (FlowState $state) => new ShowRoleParcel(id: $state->role->id))

            ->finish(fn (FlowState $state) => RoleOutcome::fromResult(
                empty($data->translations) ? SaveRoleResult::SUCCESS_NO_TRANSLATION : SaveRoleResult::SUCCESS,
                $state->roleWithTranslations
            ));
    }

    /**
     * The call saving a locale, or deleting it when sent as null.
     *
     * @param  int  $roleId
     * @param  string  $locale
     * @param  array<string, mixed>|null  $attributes
     * @return Call
     */
    protected function translationCall(int $roleId, string $locale, ?array $attributes): Call
    {
        if ($attributes === null) {
            return Call::to(DestroyRoleTranslationCapability::class, new DestroyRoleTranslationParcel(role_id: $roleId, locale: $locale))
                ->failWith(SaveRoleResult::FAILED_TRANSLATION_DESTROY);
        }

        return Call::to(SaveRoleTranslationCapability::class, SaveRoleTranslationParcel::fromArray([...$attributes, 'role_id' => $roleId, 'locale' => $locale]))
            ->failWith(SaveRoleResult::FAILED_TRANSLATION_SAVE);
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Features\Permission;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Features\Feature;
use Heritage\Features\Flow\Call;
use Heritage\Features\Flow\FlowState;
use Heritage\Outcomes\Outcome;
use Heritage\Translation\Locales;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\SavePermissionCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\ShowPermissionCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\Translation\DestroyPermissionTranslationCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\Translation\SavePermissionTranslationCapability;
use Ugarit\Artifacts\Authorization\Enums\Permission\Features\SavePermissionResult;
use Ugarit\Artifacts\Authorization\Models\Permission;
use Ugarit\Artifacts\Authorization\Outcomes\Permission\PermissionOutcome;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\SavePermissionParcel as SavePermissionCapabilityParcel;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\ShowPermissionParcel;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\Translation\DestroyPermissionTranslationParcel;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\Translation\SavePermissionTranslationParcel;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Features\SavePermissionParcel as SavePermissionFeatureParcel;

/**
 * Saves a permission with its translations.
 *
 * Flow, inside one transaction:
 * 1. permission: SavePermissionCapability saves the permission's own columns.
 * 2. translations: for each locale of the payload (['ar' => ['display_name' => ...], 'en' => null]),
 *    SavePermissionTranslationCapability creates or updates it, DestroyPermissionTranslationCapability
 *    deletes a locale sent as null. Omitted locales are left untouched.
 * 3. permissionWithTranslations: ShowPermissionCapability loads the saved permission with its translations.
 *
 * Any failed step rolls the whole save back and returns a PermissionOutcome with the step's result.
 */
#[Authorize('save', Permission::class)]
class SavePermissionFeature extends Feature
{
    /**
     * Save the permission, then each locale of its translations payload, in one transaction.
     *
     * @param  SavePermissionFeatureParcel  $data  The validated input; an attached permission is updated.
     * @return Outcome SUCCESS (or SUCCESS_NO_TRANSLATION) with the saved permission; on a failed step, the
     *                 step's result with its reason in `errors` (keyed `translations.{locale}` for a locale).
     */
    protected function perform(SavePermissionFeatureParcel $data): Outcome
    {
        return $this->flow(PermissionOutcome::class, SavePermissionResult::FAILED)
            ->step('permission', SavePermissionCapability::class, SavePermissionCapabilityParcel::fromParcel($data),
                failWith: SavePermissionResult::FAILED_MODEL_SAVE)

            ->each('translations', $data->translations ?? [],
                fn (?array $attributes, string $locale, FlowState $state) => $this->translationCall($state->permission->id, $locale, $attributes),
                errorKey: 'translations.{key}',
                context: fn (FlowState $state, string $locale) => [
                    'entity' => $state->permission->getRouteKey(),
                    'locale' => Locales::resolver()->label($locale),
                ])

            ->step('permissionWithTranslations', ShowPermissionCapability::class,
                fn (FlowState $state) => new ShowPermissionParcel(id: $state->permission->id))

            ->finish(fn (FlowState $state) => PermissionOutcome::fromResult(
                empty($data->translations) ? SavePermissionResult::SUCCESS_NO_TRANSLATION : SavePermissionResult::SUCCESS,
                $state->permissionWithTranslations
            ));
    }

    /**
     * The call saving a locale, or deleting it when sent as null.
     *
     * @param  int  $permissionId
     * @param  string  $locale
     * @param  array<string, mixed>|null  $attributes
     * @return Call
     */
    protected function translationCall(int $permissionId, string $locale, ?array $attributes): Call
    {
        if ($attributes === null) {
            return Call::to(DestroyPermissionTranslationCapability::class, new DestroyPermissionTranslationParcel(permission_id: $permissionId, locale: $locale))
                ->failWith(SavePermissionResult::FAILED_TRANSLATION_DESTROY);
        }

        return Call::to(SavePermissionTranslationCapability::class, SavePermissionTranslationParcel::fromArray([...$attributes, 'permission_id' => $permissionId, 'locale' => $locale]))
            ->failWith(SavePermissionResult::FAILED_TRANSLATION_SAVE);
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Features\User;

use Heritage\Features\Feature;
use Heritage\Features\Flow\Call;
use Heritage\Features\Flow\FlowState;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Users\Capabilities\User\SaveUserCapability;
use Ugarit\Artifacts\Users\Capabilities\User\ShowUserCapability;
use Ugarit\Artifacts\Users\Capabilities\User\Translation\SaveUserTranslationCapability;
use Ugarit\Artifacts\Users\Enums\User\Capabilities\SaveUserResult;
use Ugarit\Artifacts\Users\Outcomes\User\UserOutcome;
use Ugarit\Artifacts\Users\Parcels\User\Capabilities\SaveUserParcel as SaveUserCapabilityParcel;
use Ugarit\Artifacts\Users\Parcels\User\Capabilities\ShowUserParcel;
use Ugarit\Artifacts\Users\Parcels\User\Capabilities\Translation\SaveUserTranslationParcel;
use Ugarit\Artifacts\Users\Parcels\User\Features\SaveUserParcel as SaveUserFeatureParcel;

/**
 * Composable workflow feature that saves a User record and all of its localized
 * user_translations rows within a single atomic Flow transaction.
 *
 * Mirrors the SaveActorFeature pattern so higher-level workflows (such as
 * RegisterFeature) can compose User persistence cleanly without touching
 * repositories or translation loops directly.
 */
class SaveUserFeature extends Feature
{
    /**
     * Save the user record and each supplied translation row in one transaction.
     *
     * @param  SaveUserFeatureParcel  $data  Typed workflow parcel carrying entity_id, username, and translations keyed by locale_id.
     * @return Outcome UserOutcome carrying the persisted User model loaded with translations.
     */
    protected function perform(SaveUserFeatureParcel $data): Outcome
    {
        return $this->flow(UserOutcome::class, SaveUserResult::FAILED)
            // Step 1: Persist the base user record linked to the unified entity.
            ->step(
                'user',
                SaveUserCapability::class,
                new SaveUserCapabilityParcel(
                    entity_id: $data->entity_id,
                    username: $data->username,
                ),
                failWith: SaveUserResult::FAILED,
            )

            // Step 2: Persist each localized name/bio row keyed by locale_id.
            ->each(
                'translations',
                $data->translations,
                fn (array $attributes, int $localeId, FlowState $state) => Call::to(
                    SaveUserTranslationCapability::class,
                    new SaveUserTranslationParcel(
                        user_id: $state->user->entity_id,
                        locale_id: $localeId,
                        name: (string) $attributes['name'],
                        bio: isset($attributes['bio']) ? (string) $attributes['bio'] : null,
                    ),
                )->failWith(SaveUserResult::FAILED),
                needs: 'user',
            )

            // Step 3: Reload the user with relations for downstream workflow steps.
            ->step(
                'userWithTranslations',
                ShowUserCapability::class,
                fn (FlowState $state) => new ShowUserParcel(id: $state->user->entity_id),
                needs: 'user',
            )

            ->finish(fn (FlowState $state) => UserOutcome::fromResult(
                SaveUserResult::SUCCESS,
                $state->userWithTranslations ?? $state->user,
            ));
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Users\Capabilities\User\Translation;

use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Users\Contracts\Repositories\User\UserTranslationRepositoryInterface;
use Ugarit\Artifacts\Users\Enums\User\Capabilities\SaveUserResult;
use Ugarit\Artifacts\Users\Outcomes\User\UserOutcome;
use Ugarit\Artifacts\Users\Parcels\User\Capabilities\Translation\SaveUserTranslationParcel;

/**
 * Atomic capability persisting a single locale row in user_translations
 * strictly through UserTranslationRepositoryInterface.
 */
class SaveUserTranslationCapability extends Capability
{
    /**
     * Initialize the capability with the UserTranslation repository contract.
     *
     * @param  UserTranslationRepositoryInterface  $translations  Repository handling user_translations persistence.
     */
    public function __construct(
        protected UserTranslationRepositoryInterface $translations,
    ) {}

    /**
     * Upsert the localized user attributes for the given locale.
     *
     * @param  SaveUserTranslationParcel  $data  Typed parcel containing user_id, locale_id, name, and optional bio.
     * @return Outcome UserOutcome carrying the persisted UserTranslation record.
     */
    protected function perform(SaveUserTranslationParcel $data): Outcome
    {
        // Build the attribute payload expected by upsertForLocale.
        $attributes = [
            'name' => $data->name,
        ];

        if ($data->bio !== null) {
            $attributes['bio'] = $data->bio;
        }

        // Persist the translation row through the repository boundary.
        $translation = $this->translations->upsertForLocale(
            userEntityId: $data->user_id,
            localeId: $data->locale_id,
            attributes: $attributes,
        );

        return UserOutcome::fromResult(SaveUserResult::SUCCESS, $translation);
    }

    /**
     * Build the failure outcome when an unexpected exception occurs during persistence.
     *
     * @param  Throwable  $e  The raised exception.
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return UserOutcome::fromResult(SaveUserResult::FAILED);
    }
}

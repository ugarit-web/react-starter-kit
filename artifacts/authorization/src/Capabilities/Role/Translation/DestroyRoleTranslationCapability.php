<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Capabilities\Role\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use InvalidArgumentException;
use Throwable;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\Role\RoleTranslationRepositoryInterface;
use Ugarit\Artifacts\Authorization\Enums\Role\Capabilities\Translation\DestroyRoleTranslationResult;
use Ugarit\Artifacts\Authorization\Models\Role;
use Ugarit\Artifacts\Authorization\Outcomes\Role\RoleOutcome;
use Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\Translation\DestroyRoleTranslationParcel;

/**
 * Deletes the translation of a Role: an attached translation model, or the
 * translation of role_id + locale code.
 */
#[Authorize('translate', Role::class)]
class DestroyRoleTranslationCapability extends Capability
{
    /**
     * @param  RoleTranslationRepositoryInterface  $translations  Role translation data access.
     */
    public function __construct(protected RoleTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Delete a translation row.
     *
     * @param  DestroyRoleTranslationParcel  $data  The attached translation model, or role_id + locale.
     * @return Outcome Successful outcome, also when the locale had no translation.
     *
     * @throws InvalidArgumentException When the parcel addresses no translation (reported, then failed()).
     */
    protected function perform(DestroyRoleTranslationParcel $data): Outcome
    {
        if (! $data->getModel() && ($data->role_id === null || $data->locale === null)) {
            throw new InvalidArgumentException('A translation is addressed by an attached model or by role_id and locale.');
        }

        // Deleting a locale without a translation is a no-op, not a failure.
        $data->getModel()
            ? $this->translations->destroy($data)
            : $this->translations->destroyForLocale($data->role_id, $data->locale);

        return RoleOutcome::fromResult(DestroyRoleTranslationResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return RoleOutcome::fromResult(DestroyRoleTranslationResult::FAILED);
    }
}

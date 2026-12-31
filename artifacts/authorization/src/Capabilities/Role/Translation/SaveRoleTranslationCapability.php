<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Capabilities\Role\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\Role\RoleTranslationRepositoryInterface;
use Ugarit\Artifacts\Authorization\Enums\Role\Capabilities\Translation\SaveRoleTranslationResult;
use Ugarit\Artifacts\Authorization\Models\Role;
use Ugarit\Artifacts\Authorization\Outcomes\Role\RoleOutcome;
use Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\Translation\SaveRoleTranslationParcel;

/**
 * Creates or updates the translation of a Role for one locale.
 *
 * A parcel without an attached model is addressed by role_id + locale code: the
 * translation of that locale is created, or updated when it exists.
 */
#[Authorize('translate', Role::class)]
class SaveRoleTranslationCapability extends Capability
{
    /**
     * @param  RoleTranslationRepositoryInterface  $translations  Role translation data access.
     */
    public function __construct(protected RoleTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Persist a translation row.
     *
     * @param  SaveRoleTranslationParcel  $data  The translated values, addressed by attached model or role_id + locale.
     * @return Outcome Successful outcome carrying the saved translation.
     */
    protected function perform(SaveRoleTranslationParcel $data): Outcome
    {
        return RoleOutcome::fromResult(SaveRoleTranslationResult::SUCCESS, $this->translations->save($data));
    }

    /**
     * Build the outcome returned when perform() throws (an unknown locale included).
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return RoleOutcome::fromResult(SaveRoleTranslationResult::FAILED);
    }
}

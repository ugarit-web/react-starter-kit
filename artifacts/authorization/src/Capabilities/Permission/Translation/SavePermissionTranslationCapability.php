<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Capabilities\Permission\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\Permission\PermissionTranslationRepositoryInterface;
use Ugarit\Artifacts\Authorization\Enums\Permission\Capabilities\Translation\SavePermissionTranslationResult;
use Ugarit\Artifacts\Authorization\Models\Permission;
use Ugarit\Artifacts\Authorization\Outcomes\Permission\PermissionOutcome;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\Translation\SavePermissionTranslationParcel;

/**
 * Creates or updates the translation of a Permission for one locale.
 *
 * A parcel without an attached model is addressed by permission_id + locale code: the
 * translation of that locale is created, or updated when it exists.
 */
#[Authorize('translate', Permission::class)]
class SavePermissionTranslationCapability extends Capability
{
    /**
     * @param  PermissionTranslationRepositoryInterface  $translations  Permission translation data access.
     */
    public function __construct(protected PermissionTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Persist a translation row.
     *
     * @param  SavePermissionTranslationParcel  $data  The translated values, addressed by attached model or permission_id + locale.
     * @return Outcome Successful outcome carrying the saved translation.
     */
    protected function perform(SavePermissionTranslationParcel $data): Outcome
    {
        return PermissionOutcome::fromResult(SavePermissionTranslationResult::SUCCESS, $this->translations->save($data));
    }

    /**
     * Build the outcome returned when perform() throws (an unknown locale included).
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return PermissionOutcome::fromResult(SavePermissionTranslationResult::FAILED);
    }
}

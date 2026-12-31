<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Capabilities\Permission\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use InvalidArgumentException;
use Throwable;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\Permission\PermissionTranslationRepositoryInterface;
use Ugarit\Artifacts\Authorization\Enums\Permission\Capabilities\Translation\DestroyPermissionTranslationResult;
use Ugarit\Artifacts\Authorization\Models\Permission;
use Ugarit\Artifacts\Authorization\Outcomes\Permission\PermissionOutcome;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\Translation\DestroyPermissionTranslationParcel;

/**
 * Deletes the translation of a Permission: an attached translation model, or the
 * translation of permission_id + locale code.
 */
#[Authorize('translate', Permission::class)]
class DestroyPermissionTranslationCapability extends Capability
{
    /**
     * @param  PermissionTranslationRepositoryInterface  $translations  Permission translation data access.
     */
    public function __construct(protected PermissionTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Delete a translation row.
     *
     * @param  DestroyPermissionTranslationParcel  $data  The attached translation model, or permission_id + locale.
     * @return Outcome Successful outcome, also when the locale had no translation.
     *
     * @throws InvalidArgumentException When the parcel addresses no translation (reported, then failed()).
     */
    protected function perform(DestroyPermissionTranslationParcel $data): Outcome
    {
        if (! $data->getModel() && ($data->permission_id === null || $data->locale === null)) {
            throw new InvalidArgumentException('A translation is addressed by an attached model or by permission_id and locale.');
        }

        // Deleting a locale without a translation is a no-op, not a failure.
        $data->getModel()
            ? $this->translations->destroy($data)
            : $this->translations->destroyForLocale($data->permission_id, $data->locale);

        return PermissionOutcome::fromResult(DestroyPermissionTranslationResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return PermissionOutcome::fromResult(DestroyPermissionTranslationResult::FAILED);
    }
}

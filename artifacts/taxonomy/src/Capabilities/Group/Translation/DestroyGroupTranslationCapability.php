<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Capabilities\Group\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use InvalidArgumentException;
use Throwable;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Group\GroupTranslationRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Enums\Group\Capabilities\Translation\DestroyGroupTranslationResult;
use Ugarit\Artifacts\Taxonomy\Models\Group;
use Ugarit\Artifacts\Taxonomy\Outcomes\Group\GroupOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\Translation\DestroyGroupTranslationParcel;

/**
 * Deletes the translation of a Group: an attached translation model, or the
 * translation of group_id + locale code.
 */
#[Authorize('translate', Group::class)]
class DestroyGroupTranslationCapability extends Capability
{
    /**
     * @param  GroupTranslationRepositoryInterface  $translations  Group translation data access.
     */
    public function __construct(protected GroupTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Delete a translation row.
     *
     * @param  DestroyGroupTranslationParcel  $data  The attached translation model, or group_id + locale.
     * @return Outcome Successful outcome, also when the locale had no translation.
     *
     * @throws InvalidArgumentException When the parcel addresses no translation (reported, then failed()).
     */
    protected function perform(DestroyGroupTranslationParcel $data): Outcome
    {
        if (! $data->getModel() && ($data->group_id === null || $data->locale === null)) {
            throw new InvalidArgumentException('A translation is addressed by an attached model or by group_id and locale.');
        }

        // Deleting a locale without a translation is a no-op, not a failure.
        $data->getModel()
            ? $this->translations->destroy($data)
            : $this->translations->destroyForLocale($data->group_id, $data->locale);

        return GroupOutcome::fromResult(DestroyGroupTranslationResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return GroupOutcome::fromResult(DestroyGroupTranslationResult::FAILED);
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Capabilities\Group\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Group\GroupTranslationRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Enums\Group\Capabilities\Translation\SaveGroupTranslationResult;
use Ugarit\Artifacts\Taxonomy\Models\Group;
use Ugarit\Artifacts\Taxonomy\Outcomes\Group\GroupOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\Translation\SaveGroupTranslationParcel;

/**
 * Creates or updates the translation of a Group for one locale.
 *
 * A parcel without an attached model is addressed by group_id + locale code: the
 * translation of that locale is created, or updated when it exists.
 */
#[Authorize('translate', Group::class)]
class SaveGroupTranslationCapability extends Capability
{
    /**
     * @param  GroupTranslationRepositoryInterface  $translations  Group translation data access.
     */
    public function __construct(protected GroupTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Persist a translation row.
     *
     * @param  SaveGroupTranslationParcel  $data  The translated values, addressed by attached model or group_id + locale.
     * @return Outcome Successful outcome carrying the saved translation.
     */
    protected function perform(SaveGroupTranslationParcel $data): Outcome
    {
        return GroupOutcome::fromResult(SaveGroupTranslationResult::SUCCESS, $this->translations->save($data));
    }

    /**
     * Build the outcome returned when perform() throws (an unknown locale included).
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return GroupOutcome::fromResult(SaveGroupTranslationResult::FAILED);
    }
}

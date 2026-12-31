<?php

namespace Ugarit\Artifacts\Company\Capabilities\Branch\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Company\Contracts\Repositories\Branch\BranchTranslationRepositoryInterface;
use Ugarit\Artifacts\Company\Enums\Branch\Capabilities\Translation\SaveBranchTranslationResult;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Outcomes\Branch\BranchOutcome;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\Translation\SaveBranchTranslationParcel;

/**
 * Creates or updates the translation of a Branch for one locale.
 *
 * A parcel without an attached model is addressed by branch_id + locale code: the
 * translation of that locale is created, or updated when it exists.
 */
#[Authorize('translate', Branch::class)]
class SaveBranchTranslationCapability extends Capability
{
    /**
     * @param  BranchTranslationRepositoryInterface  $translations  Branch translation data access.
     */
    public function __construct(protected BranchTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Persist a translation row.
     *
     * @param  SaveBranchTranslationParcel  $data  The translated values, addressed by attached model or branch_id + locale.
     * @return Outcome Successful outcome carrying the saved BranchTranslation.
     */
    protected function perform(SaveBranchTranslationParcel $data): Outcome
    {
        return BranchOutcome::fromResult(SaveBranchTranslationResult::SUCCESS, $this->translations->save($data));
    }

    /**
     * Build the outcome returned when perform() throws (an unknown locale included).
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return BranchOutcome::fromResult(SaveBranchTranslationResult::FAILED);
    }
}

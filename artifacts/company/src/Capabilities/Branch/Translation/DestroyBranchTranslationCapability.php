<?php

namespace Ugarit\Artifacts\Company\Capabilities\Branch\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use InvalidArgumentException;
use Throwable;
use Ugarit\Artifacts\Company\Contracts\Repositories\Branch\BranchTranslationRepositoryInterface;
use Ugarit\Artifacts\Company\Enums\Branch\Capabilities\Translation\DestroyBranchTranslationResult;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Outcomes\Branch\BranchOutcome;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\Translation\DestroyBranchTranslationParcel;

/**
 * Deletes the translation of a Branch: an attached translation model, or the
 * translation of branch_id + locale code.
 */
#[Authorize('translate', Branch::class)]
class DestroyBranchTranslationCapability extends Capability
{
    /**
     * @param  BranchTranslationRepositoryInterface  $translations  Branch translation data access.
     */
    public function __construct(protected BranchTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Delete a translation row.
     *
     * @param  DestroyBranchTranslationParcel  $data  The attached translation model, or branch_id + locale.
     * @return Outcome Successful outcome, also when the locale had no translation.
     *
     * @throws InvalidArgumentException When the parcel addresses no translation (reported, then failed()).
     */
    protected function perform(DestroyBranchTranslationParcel $data): Outcome
    {
        if (! $data->getModel() && ($data->branch_id === null || $data->locale === null)) {
            throw new InvalidArgumentException('A translation is addressed by an attached model or by branch_id and locale.');
        }

        // Deleting a locale without a translation is a no-op, not a failure.
        $data->getModel()
            ? $this->translations->destroy($data)
            : $this->translations->destroyForLocale($data->branch_id, $data->locale);

        return BranchOutcome::fromResult(DestroyBranchTranslationResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return BranchOutcome::fromResult(DestroyBranchTranslationResult::FAILED);
    }
}

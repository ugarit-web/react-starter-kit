<?php

namespace Ugarit\Artifacts\Company\Capabilities\Branch;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Company\Contracts\Repositories\Branch\BranchRepositoryInterface;
use Ugarit\Artifacts\Company\Enums\Branch\Capabilities\SaveBranchResult;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Outcomes\Branch\BranchOutcome;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\SaveBranchParcel;

/**
 * Creates or updates a Branch model.
 *
 * Business role:
 * - Persists the Branch core entity (create/update) via BranchRepositoryInterface;
 *   translations are saved by the BranchTranslation capabilities.
 * - Treats the incoming SaveBranchParcel as the validated boundary for the save request.
 * - Returns the saved model; the controller chooses how to present it.
 */
#[Authorize('save', Branch::class)]
class SaveBranchCapability extends Capability
{
    /**
     * @param  BranchRepositoryInterface  $branches  Branch data access.
     */
    public function __construct(protected BranchRepositoryInterface $branches)
    {
        // Resolved by the container and promoted to $this->branches.
    }

    /**
     * Executes the Branch save operation.
     *
     * @param  SaveBranchParcel  $data  Branch attributes; an attached model is updated, otherwise one is created.
     * @return Outcome Successful outcome carrying the saved Branch.
     */
    protected function perform(SaveBranchParcel $data): Outcome
    {
        return BranchOutcome::fromResult(SaveBranchResult::SUCCESS, $this->branches->save($data));
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return BranchOutcome::fromResult(SaveBranchResult::FAILED);
    }
}

<?php

namespace Ugarit\Artifacts\Company\Capabilities\Branch;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Company\Enums\Branch\Capabilities\CreateBranchResult;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Outcomes\Branch\BranchOutcome;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\CreateBranchParcel;

/**
 * Prepares the Branch creation workflow (no persistence).
 */
#[Authorize('create', Branch::class)]
class CreateBranchCapability extends Capability
{
    /**
     * Execute the creation preparation logic.
     *
     * @param  CreateBranchParcel|null  $data  Optional creation context; the form needs no input.
     * @return Outcome Successful outcome without payload.
     */
    protected function perform(?CreateBranchParcel $data = null): Outcome
    {
        return BranchOutcome::fromResult(CreateBranchResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return BranchOutcome::fromResult(CreateBranchResult::FAILED);
    }
}

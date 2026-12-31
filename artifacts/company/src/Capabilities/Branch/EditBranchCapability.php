<?php

namespace Ugarit\Artifacts\Company\Capabilities\Branch;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Company\Contracts\Repositories\Branch\BranchRepositoryInterface;
use Ugarit\Artifacts\Company\Enums\Branch\Capabilities\EditBranchResult;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Outcomes\Branch\BranchOutcome;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\EditBranchParcel;

/**
 * Prepares the Branch edit workflow by loading the target model and required relations.
 */
#[Authorize('update', Branch::class)]
class EditBranchCapability extends Capability
{
    /**
     * @param  BranchRepositoryInterface  $branches  Branch data access.
     */
    public function __construct(protected BranchRepositoryInterface $branches)
    {
        // Resolved by the container and promoted to $this->branches.
    }

    /**
     * Executes the edit preparation logic.
     *
     * @param  EditBranchParcel  $data  The attached Branch model, or its id.
     * @return Outcome Successful outcome carrying the Branch with its translations; failed when the branch is missing.
     */
    protected function perform(EditBranchParcel $data): Outcome
    {
        $branch = $data->getModel() ?? ($data->id ? $this->branches->find($data->id) : null);

        if (! $branch) {
            return BranchOutcome::fromResult(EditBranchResult::FAILED);
        }

        $branch->loadMissing(['translations']);

        return BranchOutcome::fromResult(EditBranchResult::SUCCESS, $branch);
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return BranchOutcome::fromResult(EditBranchResult::FAILED);
    }
}

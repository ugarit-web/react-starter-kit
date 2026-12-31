<?php

namespace Ugarit\Artifacts\Company\Capabilities\Branch;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Company\Contracts\Repositories\Branch\BranchRepositoryInterface;
use Ugarit\Artifacts\Company\Enums\Branch\Capabilities\DestroyBranchResult;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Outcomes\Branch\BranchOutcome;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\DestroyBranchParcel;

/**
 * Deletes a Branch model via the repository.
 */
#[Authorize('delete', Branch::class)]
class DestroyBranchCapability extends Capability
{
    /**
     * @param  BranchRepositoryInterface  $branches  Branch data access.
     */
    public function __construct(protected BranchRepositoryInterface $branches)
    {
        // Resolved by the container and promoted to $this->branches.
    }

    /**
     * Executes the branch deletion.
     *
     * @param  DestroyBranchParcel  $data  The attached Branch model or its id; `force` force-deletes.
     * @return Outcome Successful outcome carrying the attached Branch, if any (naming it in the
     *                 message); failed when no branch matches.
     */
    protected function perform(DestroyBranchParcel $data): Outcome
    {
        $deleted = $this->branches->destroy($data);

        return BranchOutcome::fromResult(
            $deleted ? DestroyBranchResult::SUCCESS : DestroyBranchResult::FAILED,
            $data->getModel()
        );
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return BranchOutcome::fromResult(DestroyBranchResult::FAILED);
    }
}

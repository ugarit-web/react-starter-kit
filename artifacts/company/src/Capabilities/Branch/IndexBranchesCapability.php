<?php

namespace Ugarit\Artifacts\Company\Capabilities\Branch;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Company\Contracts\Repositories\Branch\BranchRepositoryInterface;
use Ugarit\Artifacts\Company\Enums\Branch\Capabilities\IndexBranchesResult;
use Ugarit\Artifacts\Company\Models\Branch;
use Ugarit\Artifacts\Company\Outcomes\Branch\BranchOutcome;
use Ugarit\Artifacts\Company\Parcels\Branch\Capabilities\IndexBranchParcel;

/**
 * Lists branches: filtered, searched and sorted, as one page or all of them.
 */
#[Authorize('viewAny', Branch::class)]
class IndexBranchesCapability extends Capability
{
    /**
     * @param  BranchRepositoryInterface  $branches  Branch data access.
     */
    public function __construct(protected BranchRepositoryInterface $branches)
    {
        // Resolved by the container and promoted to $this->branches.
    }

    /**
     * Executes the index logic.
     *
     * @param  IndexBranchParcel|null  $data  The listing criteria; none lists every branch.
     * @return Outcome Successful outcome carrying the branches (a paginator when a page was requested).
     */
    protected function perform(?IndexBranchParcel $data = null): Outcome
    {
        return BranchOutcome::fromResult(IndexBranchesResult::SUCCESS, $this->branches->browse($data ?? new IndexBranchParcel));
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return BranchOutcome::fromResult(IndexBranchesResult::FAILED);
    }
}

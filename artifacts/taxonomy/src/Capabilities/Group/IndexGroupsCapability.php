<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Capabilities\Group;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Group\GroupRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Enums\Group\Capabilities\IndexGroupsResult;
use Ugarit\Artifacts\Taxonomy\Models\Group;
use Ugarit\Artifacts\Taxonomy\Outcomes\Group\GroupOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\IndexGroupParcel;

/**
 * Lists the Group records matching the criteria: filtered, searched and sorted, as one page or all.
 */
#[Authorize('viewAny', Group::class)]
class IndexGroupsCapability extends Capability
{
    /**
     * @param  GroupRepositoryInterface  $groups  Data access for this capability.
     */
    public function __construct(protected GroupRepositoryInterface $groups)
    {
        // Resolved by the container and promoted to $this->groups.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  IndexGroupParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?IndexGroupParcel $data = null): Outcome
    {
        return GroupOutcome::fromResult(IndexGroupsResult::SUCCESS, $this->groups->browse($data ?? new IndexGroupParcel));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return GroupOutcome::fromResult(IndexGroupsResult::FAILED);
    }
}

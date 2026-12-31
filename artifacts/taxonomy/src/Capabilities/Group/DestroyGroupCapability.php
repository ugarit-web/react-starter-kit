<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Capabilities\Group;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Group\GroupRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Enums\Group\Capabilities\DestroyGroupResult;
use Ugarit\Artifacts\Taxonomy\Models\Group;
use Ugarit\Artifacts\Taxonomy\Outcomes\Group\GroupOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Group\Capabilities\DestroyGroupParcel;

/**
 * Deletes a Group (permanently with `force`).
 */
#[Authorize('delete', Group::class)]
class DestroyGroupCapability extends Capability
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
     * @param  DestroyGroupParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(DestroyGroupParcel $data): Outcome
    {
        return $this->groups->destroy($data)
            ? GroupOutcome::fromResult(DestroyGroupResult::SUCCESS, $data->getModel())
            : GroupOutcome::fromResult(DestroyGroupResult::FAILED);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return GroupOutcome::fromResult(DestroyGroupResult::FAILED);
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Capabilities\Behavior;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Taxonomy\Enums\Behavior\Capabilities\CreateBehaviorResult;
use Ugarit\Artifacts\Taxonomy\Models\Behavior;
use Ugarit\Artifacts\Taxonomy\Outcomes\Behavior\BehaviorOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Behavior\Capabilities\CreateBehaviorParcel;

/**
 * Prepares the Behavior creation form (no persistence).
 */
#[Authorize('create', Behavior::class)]
class CreateBehaviorCapability extends Capability
{
    /**
     * Inject the repository contracts this capability needs, e.g.
     * `protected BranchRepositoryInterface $branches`.
     */
    public function __construct()
    {
        // Promoted constructor parameters are resolved by the container.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  CreateBehaviorParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreateBehaviorParcel $data = null): Outcome
    {
        return BehaviorOutcome::fromResult(CreateBehaviorResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return BehaviorOutcome::fromResult(CreateBehaviorResult::FAILED);
    }
}

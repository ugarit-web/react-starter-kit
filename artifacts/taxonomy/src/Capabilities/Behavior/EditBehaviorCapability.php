<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Capabilities\Behavior;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Behavior\BehaviorRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Enums\Behavior\Capabilities\EditBehaviorResult;
use Ugarit\Artifacts\Taxonomy\Models\Behavior;
use Ugarit\Artifacts\Taxonomy\Outcomes\Behavior\BehaviorOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Behavior\Capabilities\EditBehaviorParcel;

/**
 * Loads a Behavior for its edit form.
 */
#[Authorize('update', Behavior::class)]
class EditBehaviorCapability extends Capability
{
    /**
     * @param  BehaviorRepositoryInterface  $behaviors  Data access for this capability.
     */
    public function __construct(protected BehaviorRepositoryInterface $behaviors)
    {
        // Resolved by the container and promoted to $this->behaviors.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  EditBehaviorParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(EditBehaviorParcel $data): Outcome
    {
        $behavior = $data->getModel() ?? $this->behaviors->find($data->id);

        if (! $behavior) {
            return BehaviorOutcome::fromResult(EditBehaviorResult::FAILED);
        }

        return BehaviorOutcome::fromResult(EditBehaviorResult::SUCCESS, $behavior);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return BehaviorOutcome::fromResult(EditBehaviorResult::FAILED);
    }
}

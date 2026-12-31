<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Capabilities\Classification;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Taxonomy\Enums\Classification\Capabilities\CreateClassificationResult;
use Ugarit\Artifacts\Taxonomy\Models\Classification;
use Ugarit\Artifacts\Taxonomy\Outcomes\Classification\ClassificationOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Classification\Capabilities\CreateClassificationParcel;

/**
 * Prepares the Classification creation form (no persistence).
 */
#[Authorize('create', Classification::class)]
class CreateClassificationCapability extends Capability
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
     * @param  CreateClassificationParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreateClassificationParcel $data = null): Outcome
    {
        return ClassificationOutcome::fromResult(CreateClassificationResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ClassificationOutcome::fromResult(CreateClassificationResult::FAILED);
    }
}

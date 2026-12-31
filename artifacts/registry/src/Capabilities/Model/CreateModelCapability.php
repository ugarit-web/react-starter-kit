<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Capabilities\Model;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Registry\Enums\Model\Capabilities\CreateModelResult;
use Ugarit\Artifacts\Registry\Models\Model;
use Ugarit\Artifacts\Registry\Outcomes\Model\ModelOutcome;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\CreateModelParcel;

/**
 * Prepares the Model creation form (no persistence).
 */
#[Authorize('create', Model::class)]
class CreateModelCapability extends Capability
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
     * @param  CreateModelParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreateModelParcel $data = null): Outcome
    {
        return ModelOutcome::fromResult(CreateModelResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ModelOutcome::fromResult(CreateModelResult::FAILED);
    }
}

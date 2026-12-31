<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Capabilities\Type;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Taxonomy\Enums\Type\Capabilities\CreateTypeResult;
use Ugarit\Artifacts\Taxonomy\Models\Type;
use Ugarit\Artifacts\Taxonomy\Outcomes\Type\TypeOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\CreateTypeParcel;

/**
 * Prepares the Type creation form (no persistence).
 */
#[Authorize('create', Type::class)]
class CreateTypeCapability extends Capability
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
     * @param  CreateTypeParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreateTypeParcel $data = null): Outcome
    {
        return TypeOutcome::fromResult(CreateTypeResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return TypeOutcome::fromResult(CreateTypeResult::FAILED);
    }
}

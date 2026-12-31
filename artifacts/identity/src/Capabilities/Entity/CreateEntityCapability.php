<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Capabilities\Entity;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Identity\Enums\Entity\Capabilities\CreateEntityResult;
use Ugarit\Artifacts\Identity\Models\Entity;
use Ugarit\Artifacts\Identity\Outcomes\Entity\EntityOutcome;
use Ugarit\Artifacts\Identity\Parcels\Entity\Capabilities\CreateEntityParcel;

/**
 * Prepares the Entity creation form (no persistence).
 */
#[Authorize('create', Entity::class)]
class CreateEntityCapability extends Capability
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
     * @param  CreateEntityParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreateEntityParcel $data = null): Outcome
    {
        return EntityOutcome::fromResult(CreateEntityResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return EntityOutcome::fromResult(CreateEntityResult::FAILED);
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Capabilities\Entity;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Identity\Contracts\Repositories\Entity\EntityRepositoryInterface;
use Ugarit\Artifacts\Identity\Enums\Entity\Capabilities\SaveEntityResult;
use Ugarit\Artifacts\Identity\Models\Entity;
use Ugarit\Artifacts\Identity\Outcomes\Entity\EntityOutcome;
use Ugarit\Artifacts\Identity\Parcels\Entity\Capabilities\SaveEntityParcel;

/**
 * Creates a Entity, or updates the attached one.
 */
#[Authorize('save', Entity::class)]
class SaveEntityCapability extends Capability
{
    /**
     * @param  EntityRepositoryInterface  $entities  Data access for this capability.
     */
    public function __construct(protected EntityRepositoryInterface $entities)
    {
        // Resolved by the container and promoted to $this->entities.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  SaveEntityParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(SaveEntityParcel $data): Outcome
    {
        return EntityOutcome::fromResult(SaveEntityResult::SUCCESS, $this->entities->save($data));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return EntityOutcome::fromResult(SaveEntityResult::FAILED);
    }
}

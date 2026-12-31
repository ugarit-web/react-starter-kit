<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Capabilities\Type;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Type\TypeRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Enums\Type\Capabilities\DestroyTypeResult;
use Ugarit\Artifacts\Taxonomy\Models\Type;
use Ugarit\Artifacts\Taxonomy\Outcomes\Type\TypeOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\DestroyTypeParcel;

/**
 * Deletes a Type (permanently with `force`).
 */
#[Authorize('delete', Type::class)]
class DestroyTypeCapability extends Capability
{
    /**
     * @param  TypeRepositoryInterface  $types  Data access for this capability.
     */
    public function __construct(protected TypeRepositoryInterface $types)
    {
        // Resolved by the container and promoted to $this->types.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  DestroyTypeParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(DestroyTypeParcel $data): Outcome
    {
        return $this->types->destroy($data)
            ? TypeOutcome::fromResult(DestroyTypeResult::SUCCESS, $data->getModel())
            : TypeOutcome::fromResult(DestroyTypeResult::FAILED);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return TypeOutcome::fromResult(DestroyTypeResult::FAILED);
    }
}

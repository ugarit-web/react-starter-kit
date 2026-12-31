<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Capabilities\Type;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Type\TypeRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Enums\Type\Capabilities\IndexTypesResult;
use Ugarit\Artifacts\Taxonomy\Models\Type;
use Ugarit\Artifacts\Taxonomy\Outcomes\Type\TypeOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\IndexTypeParcel;

/**
 * Lists the Type records matching the criteria: filtered, searched and sorted, as one page or all.
 */
#[Authorize('viewAny', Type::class)]
class IndexTypesCapability extends Capability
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
     * @param  IndexTypeParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?IndexTypeParcel $data = null): Outcome
    {
        return TypeOutcome::fromResult(IndexTypesResult::SUCCESS, $this->types->browse($data ?? new IndexTypeParcel));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return TypeOutcome::fromResult(IndexTypesResult::FAILED);
    }
}

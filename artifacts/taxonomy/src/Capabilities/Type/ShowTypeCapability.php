<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Capabilities\Type;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Type\TypeRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Enums\Type\Capabilities\ShowTypeResult;
use Ugarit\Artifacts\Taxonomy\Models\Type;
use Ugarit\Artifacts\Taxonomy\Outcomes\Type\TypeOutcome;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\ShowTypeParcel;

/**
 * Loads a Type with its translations for display.
 */
#[Authorize('view', Type::class)]
class ShowTypeCapability extends Capability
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
     * @param  ShowTypeParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(ShowTypeParcel $data): Outcome
    {
        $type = $data->getModel() ?? $this->types->find($data->id);

        if (! $type) {
            return TypeOutcome::fromResult(ShowTypeResult::FAILED);
        }

        return TypeOutcome::fromResult(ShowTypeResult::SUCCESS, $type->loadMissing(['translations']));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return TypeOutcome::fromResult(ShowTypeResult::FAILED);
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Capabilities\Model;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Registry\Contracts\Repositories\Model\ModelRepositoryInterface;
use Ugarit\Artifacts\Registry\Enums\Model\Capabilities\SaveModelResult;
use Ugarit\Artifacts\Registry\Models\Model;
use Ugarit\Artifacts\Registry\Outcomes\Model\ModelOutcome;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\SaveModelParcel;

/**
 * Creates a Model, or updates the attached one.
 */
#[Authorize('save', Model::class)]
class SaveModelCapability extends Capability
{
    /**
     * @param  ModelRepositoryInterface  $models  Data access for this capability.
     */
    public function __construct(protected ModelRepositoryInterface $models)
    {
        // Resolved by the container and promoted to $this->models.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  SaveModelParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(SaveModelParcel $data): Outcome
    {
        return ModelOutcome::fromResult(SaveModelResult::SUCCESS, $this->models->save($data));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ModelOutcome::fromResult(SaveModelResult::FAILED);
    }
}

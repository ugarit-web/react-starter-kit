<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Capabilities\Model;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Registry\Contracts\Repositories\Model\ModelRepositoryInterface;
use Ugarit\Artifacts\Registry\Enums\Model\Capabilities\DestroyModelResult;
use Ugarit\Artifacts\Registry\Models\Model;
use Ugarit\Artifacts\Registry\Outcomes\Model\ModelOutcome;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\DestroyModelParcel;

/**
 * Deletes a Model (permanently with `force`).
 */
#[Authorize('delete', Model::class)]
class DestroyModelCapability extends Capability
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
     * @param  DestroyModelParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(DestroyModelParcel $data): Outcome
    {
        return $this->models->destroy($data)
            ? ModelOutcome::fromResult(DestroyModelResult::SUCCESS, $data->getModel())
            : ModelOutcome::fromResult(DestroyModelResult::FAILED);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ModelOutcome::fromResult(DestroyModelResult::FAILED);
    }
}

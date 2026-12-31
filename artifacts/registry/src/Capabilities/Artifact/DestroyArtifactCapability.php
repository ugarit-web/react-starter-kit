<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Capabilities\Artifact;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Registry\Contracts\Repositories\Artifact\ArtifactRepositoryInterface;
use Ugarit\Artifacts\Registry\Enums\Artifact\Capabilities\DestroyArtifactResult;
use Ugarit\Artifacts\Registry\Models\Artifact;
use Ugarit\Artifacts\Registry\Outcomes\Artifact\ArtifactOutcome;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\DestroyArtifactParcel;

/**
 * Deletes a Artifact (permanently with `force`).
 */
#[Authorize('delete', Artifact::class)]
class DestroyArtifactCapability extends Capability
{
    /**
     * @param  ArtifactRepositoryInterface  $artifacts  Data access for this capability.
     */
    public function __construct(protected ArtifactRepositoryInterface $artifacts)
    {
        // Resolved by the container and promoted to $this->artifacts.
    }

    /**
     * Execute the capability business logic.
     *
     * The parameter type declares the accepted Parcel; a nullable type also accepts no input.
     * Throw a CapabilityException to fail with displayable errors without reporting.
     *
     * @param  DestroyArtifactParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(DestroyArtifactParcel $data): Outcome
    {
        return $this->artifacts->destroy($data)
            ? ArtifactOutcome::fromResult(DestroyArtifactResult::SUCCESS, $data->getModel())
            : ArtifactOutcome::fromResult(DestroyArtifactResult::FAILED);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ArtifactOutcome::fromResult(DestroyArtifactResult::FAILED);
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Capabilities\Artifact;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Registry\Contracts\Repositories\Artifact\ArtifactRepositoryInterface;
use Ugarit\Artifacts\Registry\Enums\Artifact\Capabilities\ShowArtifactResult;
use Ugarit\Artifacts\Registry\Models\Artifact;
use Ugarit\Artifacts\Registry\Outcomes\Artifact\ArtifactOutcome;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\ShowArtifactParcel;

/**
 * Loads an Artifact model with its translations and relations for display.
 */
#[Authorize('view', Artifact::class)]
class ShowArtifactCapability extends Capability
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
     * @param  ShowArtifactParcel  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(ShowArtifactParcel $data): Outcome
    {
        $artifact = $data->getModel() ?? $this->artifacts->find($data->id);

        if (! $artifact) {
            return ArtifactOutcome::fromResult(ShowArtifactResult::FAILED);
        }

        return ArtifactOutcome::fromResult(ShowArtifactResult::SUCCESS, $artifact->loadMissing(['translations', 'models']));
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ArtifactOutcome::fromResult(ShowArtifactResult::FAILED);
    }
}

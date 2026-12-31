<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Capabilities\Artifact;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Registry\Enums\Artifact\Capabilities\CreateArtifactResult;
use Ugarit\Artifacts\Registry\Models\Artifact;
use Ugarit\Artifacts\Registry\Outcomes\Artifact\ArtifactOutcome;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\CreateArtifactParcel;

/**
 * Prepares the Artifact creation form (no persistence).
 */
#[Authorize('create', Artifact::class)]
class CreateArtifactCapability extends Capability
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
     * @param  CreateArtifactParcel|null  $data  The input parcel.
     * @return Outcome
     */
    protected function perform(?CreateArtifactParcel $data = null): Outcome
    {
        return ArtifactOutcome::fromResult(CreateArtifactResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws; unexpected exceptions are already reported.
     *
     * @param  Throwable  $e  The exception raised by perform().
     * @return Outcome
     */
    protected function failed(Throwable $e): Outcome
    {
        return ArtifactOutcome::fromResult(CreateArtifactResult::FAILED);
    }
}

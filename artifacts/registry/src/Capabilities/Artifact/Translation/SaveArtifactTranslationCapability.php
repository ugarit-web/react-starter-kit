<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Capabilities\Artifact\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use Throwable;
use Ugarit\Artifacts\Registry\Contracts\Repositories\Artifact\ArtifactTranslationRepositoryInterface;
use Ugarit\Artifacts\Registry\Enums\Artifact\Capabilities\Translation\SaveArtifactTranslationResult;
use Ugarit\Artifacts\Registry\Models\Artifact;
use Ugarit\Artifacts\Registry\Outcomes\Artifact\ArtifactOutcome;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\Translation\SaveArtifactTranslationParcel;

/**
 * Creates or updates the translation of a Artifact for one locale.
 *
 * A parcel without an attached model is addressed by artifact_id + locale code: the
 * translation of that locale is created, or updated when it exists.
 */
#[Authorize('translate', Artifact::class)]
class SaveArtifactTranslationCapability extends Capability
{
    /**
     * @param  ArtifactTranslationRepositoryInterface  $translations  Artifact translation data access.
     */
    public function __construct(protected ArtifactTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Persist a translation row.
     *
     * @param  SaveArtifactTranslationParcel  $data  The translated values, addressed by attached model or artifact_id + locale.
     * @return Outcome Successful outcome carrying the saved translation.
     */
    protected function perform(SaveArtifactTranslationParcel $data): Outcome
    {
        return ArtifactOutcome::fromResult(SaveArtifactTranslationResult::SUCCESS, $this->translations->save($data));
    }

    /**
     * Build the outcome returned when perform() throws (an unknown locale included).
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return ArtifactOutcome::fromResult(SaveArtifactTranslationResult::FAILED);
    }
}

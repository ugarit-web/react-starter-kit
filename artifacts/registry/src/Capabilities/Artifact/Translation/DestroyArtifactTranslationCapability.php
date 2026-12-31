<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Capabilities\Artifact\Translation;

use Heritage\Capabilities\Attributes\Authorize;
use Heritage\Capabilities\Capability;
use Heritage\Outcomes\Outcome;
use InvalidArgumentException;
use Throwable;
use Ugarit\Artifacts\Registry\Contracts\Repositories\Artifact\ArtifactTranslationRepositoryInterface;
use Ugarit\Artifacts\Registry\Enums\Artifact\Capabilities\Translation\DestroyArtifactTranslationResult;
use Ugarit\Artifacts\Registry\Models\Artifact;
use Ugarit\Artifacts\Registry\Outcomes\Artifact\ArtifactOutcome;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\Translation\DestroyArtifactTranslationParcel;

/**
 * Deletes the translation of a Artifact: an attached translation model, or the
 * translation of artifact_id + locale code.
 */
#[Authorize('translate', Artifact::class)]
class DestroyArtifactTranslationCapability extends Capability
{
    /**
     * @param  ArtifactTranslationRepositoryInterface  $translations  Artifact translation data access.
     */
    public function __construct(protected ArtifactTranslationRepositoryInterface $translations)
    {
        // Resolved by the container and promoted to $this->translations.
    }

    /**
     * Delete a translation row.
     *
     * @param  DestroyArtifactTranslationParcel  $data  The attached translation model, or artifact_id + locale.
     * @return Outcome Successful outcome, also when the locale had no translation.
     *
     * @throws InvalidArgumentException When the parcel addresses no translation (reported, then failed()).
     */
    protected function perform(DestroyArtifactTranslationParcel $data): Outcome
    {
        if (! $data->getModel() && ($data->artifact_id === null || $data->locale === null)) {
            throw new InvalidArgumentException('A translation is addressed by an attached model or by artifact_id and locale.');
        }

        // Deleting a locale without a translation is a no-op, not a failure.
        $data->getModel()
            ? $this->translations->destroy($data)
            : $this->translations->destroyForLocale($data->artifact_id, $data->locale);

        return ArtifactOutcome::fromResult(DestroyArtifactTranslationResult::SUCCESS);
    }

    /**
     * Build the outcome returned when perform() throws.
     *
     * @param  Throwable  $e  The reported exception.
     * @return Outcome Failed outcome without payload.
     */
    protected function failed(Throwable $e): Outcome
    {
        return ArtifactOutcome::fromResult(DestroyArtifactTranslationResult::FAILED);
    }
}

<?php

namespace Ugarit\Artifacts\Registry\Http\Controllers\Artifact\Capabilities;

use Heritage\Database\Eloquent\RuntimeTranslation;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\Translation\DestroyArtifactTranslationCapability;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\Translation\SaveArtifactTranslationCapability;
use Ugarit\Artifacts\Registry\Http\Requests\Artifact\Capabilities\Translation\DestroyArtifactTranslationRequest;
use Ugarit\Artifacts\Registry\Http\Requests\Artifact\Capabilities\Translation\StoreArtifactTranslationRequest;
use Ugarit\Artifacts\Registry\Http\Requests\Artifact\Capabilities\Translation\UpdateArtifactTranslationRequest;
use Ugarit\Artifacts\Registry\Http\Resources\Artifact\Translation\ArtifactTranslationResource;
use Ugarit\Artifacts\Registry\Models\Artifact;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\Translation\DestroyArtifactTranslationParcel;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\Translation\SaveArtifactTranslationParcel;

/**
 * Handles the HTTP endpoints of the Artifact translations, nested under their artifact.
 */
class ArtifactTranslationController extends Controller
{
    /**
     * Create the translation of a artifact for one locale.
     *
     * @param  StoreArtifactTranslationRequest  $request  Validated creation payload.
     * @param  Artifact  $artifact  Resolved via route-model binding.
     * @return mixed
     */
    public function store(StoreArtifactTranslationRequest $request, Artifact $artifact)
    {
        return $this->back(
            SaveArtifactTranslationCapability::class,
            SaveArtifactTranslationParcel::fromArray([...$request->validated(), 'artifact_id' => $artifact->id]),
            ArtifactTranslationResource::class,
        );
    }

    /**
     * Update a translation of a artifact.
     *
     * @param  UpdateArtifactTranslationRequest  $request  Validated update payload.
     * @param  Artifact  $artifact  Resolved via route-model binding.
     * @param  RuntimeTranslation  $artifactTranslation  Resolved through the artifact (404 for another artifact's).
     * @return mixed
     */
    public function update(UpdateArtifactTranslationRequest $request, Artifact $artifact, RuntimeTranslation $artifactTranslation)
    {
        return $this->back(
            SaveArtifactTranslationCapability::class,
            SaveArtifactTranslationParcel::fromArray($request->validated())->setModel($artifactTranslation),
            ArtifactTranslationResource::class,
        );
    }

    /**
     * Delete a translation of a artifact.
     *
     * @param  DestroyArtifactTranslationRequest  $request  Validated deletion payload.
     * @param  Artifact  $artifact  Resolved via route-model binding.
     * @param  RuntimeTranslation  $artifactTranslation  Resolved through the artifact (404 for another artifact's).
     * @return mixed
     */
    public function destroy(DestroyArtifactTranslationRequest $request, Artifact $artifact, RuntimeTranslation $artifactTranslation)
    {
        return $this->back(
            DestroyArtifactTranslationCapability::class,
            DestroyArtifactTranslationParcel::fromArray(['artifact_id' => $artifact->id])->setModel($artifactTranslation),
        );
    }
}

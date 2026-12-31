<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Http\Controllers\Artifact\Features;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\Registry\Features\Artifact\SaveArtifactFeature;
use Ugarit\Artifacts\Registry\Http\Requests\Artifact\Features\StoreArtifactRequest;
use Ugarit\Artifacts\Registry\Http\Requests\Artifact\Features\UpdateArtifactRequest;
use Ugarit\Artifacts\Registry\Http\Resources\Artifact\ArtifactResource;
use Ugarit\Artifacts\Registry\Models\Artifact;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Features\SaveArtifactParcel;

/**
 * Handles the HTTP endpoints of the Artifact features: saving a artifact with its translations.
 */
class ArtifactController extends Controller
{
    /**
     * Create a artifact with its translations.
     *
     * @param  StoreArtifactRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreArtifactRequest $request)
    {
        return $this->back(SaveArtifactFeature::class, SaveArtifactParcel::fromArray($request->validated()), ArtifactResource::class);
    }

    /**
     * Update a artifact and its translations.
     *
     * @param  UpdateArtifactRequest  $request  Validated update payload.
     * @param  Artifact  $artifact  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateArtifactRequest $request, Artifact $artifact)
    {
        return $this->back(SaveArtifactFeature::class, SaveArtifactParcel::fromArray($request->validated())->setModel($artifact), ArtifactResource::class);
    }
}

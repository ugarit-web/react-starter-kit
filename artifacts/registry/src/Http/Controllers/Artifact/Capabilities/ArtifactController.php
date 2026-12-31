<?php

namespace Ugarit\Artifacts\Registry\Http\Controllers\Artifact\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\CreateArtifactCapability;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\DestroyArtifactCapability;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\EditArtifactCapability;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\IndexArtifactsCapability;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\SaveArtifactCapability;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\ShowArtifactCapability;
use Ugarit\Artifacts\Registry\Http\Requests\Artifact\Capabilities\DestroyArtifactRequest;
use Ugarit\Artifacts\Registry\Http\Requests\Artifact\Capabilities\StoreArtifactRequest;
use Ugarit\Artifacts\Registry\Http\Requests\Artifact\Capabilities\UpdateArtifactRequest;
use Ugarit\Artifacts\Registry\Http\Resources\Artifact\ArtifactResource;
use Ugarit\Artifacts\Registry\Models\Artifact;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\DestroyArtifactParcel;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\EditArtifactParcel;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\IndexArtifactParcel;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\SaveArtifactParcel;
use Ugarit\Artifacts\Registry\Parcels\Artifact\Capabilities\ShowArtifactParcel;

/**
 * Handles the HTTP endpoints of the Artifact capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class ArtifactController extends Controller
{
    /**
     * List artifacts, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexArtifactsCapability::class, IndexArtifactParcel::fromQuery($request->query()), 'registry::artifact/Index', ArtifactResource::class);
    }

    /**
     * Render the create artifact form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateArtifactCapability::class, null, 'registry::artifact/Create');
    }

    /**
     * Create a artifact.
     *
     * @param  StoreArtifactRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreArtifactRequest $request)
    {
        return $this->back(SaveArtifactCapability::class, SaveArtifactParcel::fromArray($request->validated()), ArtifactResource::class);
    }

    /**
     * Show a artifact.
     *
     * @param  Artifact  $artifact  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Artifact $artifact)
    {
        return $this->page(ShowArtifactCapability::class, ShowArtifactParcel::fromModel($artifact, true), 'registry::artifact/Show', ArtifactResource::class);
    }

    /**
     * Render the edit form of a artifact.
     *
     * @param  Artifact  $artifact  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Artifact $artifact)
    {
        return $this->page(EditArtifactCapability::class, EditArtifactParcel::fromModel($artifact, true), 'registry::artifact/Edit', ArtifactResource::class);
    }

    /**
     * Update a artifact.
     *
     * @param  UpdateArtifactRequest  $request  Validated update payload.
     * @param  Artifact  $artifact  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateArtifactRequest $request, Artifact $artifact)
    {
        return $this->back(SaveArtifactCapability::class, SaveArtifactParcel::fromArray($request->validated())->setModel($artifact), ArtifactResource::class);
    }

    /**
     * Delete a artifact, then go to the index (back when it fails).
     *
     * @param  DestroyArtifactRequest  $request  Validated deletion payload.
     * @param  Artifact  $artifact  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyArtifactRequest $request, Artifact $artifact)
    {
        return $this->toRoute(
            DestroyArtifactCapability::class,
            DestroyArtifactParcel::fromArray([...$request->validated(), 'id' => $artifact->id])->setModel($artifact),
            'artifact.index'
        );
    }
}

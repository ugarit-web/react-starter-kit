<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Controllers\Classification\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Taxonomy\Capabilities\Classification\CreateClassificationCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Classification\DestroyClassificationCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Classification\EditClassificationCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Classification\IndexClassificationsCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Classification\SaveClassificationCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Classification\ShowClassificationCapability;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Classification\Capabilities\DestroyClassificationRequest;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Classification\Capabilities\StoreClassificationRequest;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Classification\Capabilities\UpdateClassificationRequest;
use Ugarit\Artifacts\Taxonomy\Http\Resources\Classification\ClassificationResource;
use Ugarit\Artifacts\Taxonomy\Models\Classification;
use Ugarit\Artifacts\Taxonomy\Parcels\Classification\Capabilities\DestroyClassificationParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Classification\Capabilities\EditClassificationParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Classification\Capabilities\IndexClassificationParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Classification\Capabilities\SaveClassificationParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Classification\Capabilities\ShowClassificationParcel;

/**
 * Handles the HTTP endpoints of the Classification capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class ClassificationController extends Controller
{
    /**
     * List classifications, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexClassificationsCapability::class, IndexClassificationParcel::fromQuery($request->query()), 'taxonomy::classification/Index', ClassificationResource::class);
    }

    /**
     * Render the create classification form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateClassificationCapability::class, null, 'taxonomy::classification/Create');
    }

    /**
     * Create a classification.
     *
     * @param  StoreClassificationRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreClassificationRequest $request)
    {
        return $this->back(SaveClassificationCapability::class, SaveClassificationParcel::fromArray($request->validated()), ClassificationResource::class);
    }

    /**
     * Show a classification.
     *
     * @param  Classification  $classification  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Classification $classification)
    {
        return $this->page(ShowClassificationCapability::class, ShowClassificationParcel::fromModel($classification, true), 'taxonomy::classification/Show', ClassificationResource::class);
    }

    /**
     * Render the edit form of a classification.
     *
     * @param  Classification  $classification  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Classification $classification)
    {
        return $this->page(EditClassificationCapability::class, EditClassificationParcel::fromModel($classification, true), 'taxonomy::classification/Edit', ClassificationResource::class);
    }

    /**
     * Update a classification.
     *
     * @param  UpdateClassificationRequest  $request  Validated update payload.
     * @param  Classification  $classification  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateClassificationRequest $request, Classification $classification)
    {
        return $this->back(SaveClassificationCapability::class, SaveClassificationParcel::fromArray($request->validated())->setModel($classification), ClassificationResource::class);
    }

    /**
     * Delete a classification, then go to the index (back when it fails).
     *
     * @param  DestroyClassificationRequest  $request  Validated deletion payload.
     * @param  Classification  $classification  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyClassificationRequest $request, Classification $classification)
    {
        return $this->toRoute(
            DestroyClassificationCapability::class,
            DestroyClassificationParcel::fromArray([...$request->validated(), 'id' => $classification->id])->setModel($classification),
            'classification.index'
        );
    }
}

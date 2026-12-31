<?php

namespace Ugarit\Artifacts\Registry\Http\Controllers\Model\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Registry\Capabilities\Model\CreateModelCapability;
use Ugarit\Artifacts\Registry\Capabilities\Model\DestroyModelCapability;
use Ugarit\Artifacts\Registry\Capabilities\Model\EditModelCapability;
use Ugarit\Artifacts\Registry\Capabilities\Model\IndexModelsCapability;
use Ugarit\Artifacts\Registry\Capabilities\Model\SaveModelCapability;
use Ugarit\Artifacts\Registry\Capabilities\Model\ShowModelCapability;
use Ugarit\Artifacts\Registry\Http\Requests\Model\Capabilities\DestroyModelRequest;
use Ugarit\Artifacts\Registry\Http\Requests\Model\Capabilities\StoreModelRequest;
use Ugarit\Artifacts\Registry\Http\Requests\Model\Capabilities\UpdateModelRequest;
use Ugarit\Artifacts\Registry\Http\Resources\Model\ModelResource;
use Ugarit\Artifacts\Registry\Models\Model;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\DestroyModelParcel;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\EditModelParcel;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\IndexModelParcel;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\SaveModelParcel;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\ShowModelParcel;

/**
 * Handles the HTTP endpoints of the Model capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class ModelController extends Controller
{
    /**
     * List models, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexModelsCapability::class, IndexModelParcel::fromQuery($request->query()), 'registry::model/Index', ModelResource::class);
    }

    /**
     * Render the create model form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateModelCapability::class, null, 'registry::model/Create');
    }

    /**
     * Create a model.
     *
     * @param  StoreModelRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreModelRequest $request)
    {
        return $this->back(SaveModelCapability::class, SaveModelParcel::fromArray($request->validated()), ModelResource::class);
    }

    /**
     * Show a model.
     *
     * @param  Model  $model  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Model $model)
    {
        return $this->page(ShowModelCapability::class, ShowModelParcel::fromModel($model, true), 'registry::model/Show', ModelResource::class);
    }

    /**
     * Render the edit form of a model.
     *
     * @param  Model  $model  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Model $model)
    {
        return $this->page(EditModelCapability::class, EditModelParcel::fromModel($model, true), 'registry::model/Edit', ModelResource::class);
    }

    /**
     * Update a model.
     *
     * @param  UpdateModelRequest  $request  Validated update payload.
     * @param  Model  $model  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateModelRequest $request, Model $model)
    {
        return $this->back(SaveModelCapability::class, SaveModelParcel::fromArray($request->validated())->setModel($model), ModelResource::class);
    }

    /**
     * Delete a model, then go to the index (back when it fails).
     *
     * @param  DestroyModelRequest  $request  Validated deletion payload.
     * @param  Model  $model  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyModelRequest $request, Model $model)
    {
        return $this->toRoute(
            DestroyModelCapability::class,
            DestroyModelParcel::fromArray([...$request->validated(), 'id' => $model->id])->setModel($model),
            'model.index'
        );
    }
}

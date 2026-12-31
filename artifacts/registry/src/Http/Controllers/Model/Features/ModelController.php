<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Http\Controllers\Model\Features;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\Registry\Features\Model\SaveModelFeature;
use Ugarit\Artifacts\Registry\Http\Requests\Model\Features\StoreModelRequest;
use Ugarit\Artifacts\Registry\Http\Requests\Model\Features\UpdateModelRequest;
use Ugarit\Artifacts\Registry\Http\Resources\Model\ModelResource;
use Ugarit\Artifacts\Registry\Models\Model;
use Ugarit\Artifacts\Registry\Parcels\Model\Features\SaveModelParcel;

/**
 * Handles the HTTP endpoints of the Model features: saving a model with its translations.
 */
class ModelController extends Controller
{
    /**
     * Create a model with its translations.
     *
     * @param  StoreModelRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreModelRequest $request)
    {
        return $this->back(SaveModelFeature::class, SaveModelParcel::fromArray($request->validated()), ModelResource::class);
    }

    /**
     * Update a model and its translations.
     *
     * @param  UpdateModelRequest  $request  Validated update payload.
     * @param  Model  $model  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateModelRequest $request, Model $model)
    {
        return $this->back(SaveModelFeature::class, SaveModelParcel::fromArray($request->validated())->setModel($model), ModelResource::class);
    }
}

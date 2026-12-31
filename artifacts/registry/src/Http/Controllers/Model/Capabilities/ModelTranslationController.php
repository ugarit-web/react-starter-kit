<?php

namespace Ugarit\Artifacts\Registry\Http\Controllers\Model\Capabilities;

use Heritage\Database\Eloquent\RuntimeTranslation;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Registry\Capabilities\Model\Translation\DestroyModelTranslationCapability;
use Ugarit\Artifacts\Registry\Capabilities\Model\Translation\SaveModelTranslationCapability;
use Ugarit\Artifacts\Registry\Http\Requests\Model\Capabilities\Translation\DestroyModelTranslationRequest;
use Ugarit\Artifacts\Registry\Http\Requests\Model\Capabilities\Translation\StoreModelTranslationRequest;
use Ugarit\Artifacts\Registry\Http\Requests\Model\Capabilities\Translation\UpdateModelTranslationRequest;
use Ugarit\Artifacts\Registry\Http\Resources\Model\Translation\ModelTranslationResource;
use Ugarit\Artifacts\Registry\Models\Model;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\Translation\DestroyModelTranslationParcel;
use Ugarit\Artifacts\Registry\Parcels\Model\Capabilities\Translation\SaveModelTranslationParcel;

/**
 * Handles the HTTP endpoints of the Model translations, nested under their model.
 */
class ModelTranslationController extends Controller
{
    /**
     * Create the translation of a model for one locale.
     *
     * @param  StoreModelTranslationRequest  $request  Validated creation payload.
     * @param  Model  $model  Resolved via route-model binding.
     * @return mixed
     */
    public function store(StoreModelTranslationRequest $request, Model $model)
    {
        return $this->back(
            SaveModelTranslationCapability::class,
            SaveModelTranslationParcel::fromArray([...$request->validated(), 'model_id' => $model->id]),
            ModelTranslationResource::class,
        );
    }

    /**
     * Update a translation of a model.
     *
     * @param  UpdateModelTranslationRequest  $request  Validated update payload.
     * @param  Model  $model  Resolved via route-model binding.
     * @param  RuntimeTranslation  $modelTranslation  Resolved through the model (404 for another model's).
     * @return mixed
     */
    public function update(UpdateModelTranslationRequest $request, Model $model, RuntimeTranslation $modelTranslation)
    {
        return $this->back(
            SaveModelTranslationCapability::class,
            SaveModelTranslationParcel::fromArray($request->validated())->setModel($modelTranslation),
            ModelTranslationResource::class,
        );
    }

    /**
     * Delete a translation of a model.
     *
     * @param  DestroyModelTranslationRequest  $request  Validated deletion payload.
     * @param  Model  $model  Resolved via route-model binding.
     * @param  RuntimeTranslation  $modelTranslation  Resolved through the model (404 for another model's).
     * @return mixed
     */
    public function destroy(DestroyModelTranslationRequest $request, Model $model, RuntimeTranslation $modelTranslation)
    {
        return $this->back(
            DestroyModelTranslationCapability::class,
            DestroyModelTranslationParcel::fromArray(['model_id' => $model->id])->setModel($modelTranslation),
        );
    }
}

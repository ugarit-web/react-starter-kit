<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Controllers\Type\Capabilities;

use Heritage\Database\Eloquent\RuntimeTranslation;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\Translation\DestroyTypeTranslationCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\Translation\SaveTypeTranslationCapability;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Type\Capabilities\Translation\DestroyTypeTranslationRequest;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Type\Capabilities\Translation\StoreTypeTranslationRequest;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Type\Capabilities\Translation\UpdateTypeTranslationRequest;
use Ugarit\Artifacts\Taxonomy\Http\Resources\Type\Translation\TypeTranslationResource;
use Ugarit\Artifacts\Taxonomy\Models\Type;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\Translation\DestroyTypeTranslationParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\Translation\SaveTypeTranslationParcel;

/**
 * Handles the HTTP endpoints of the Type translations, nested under their type.
 */
class TypeTranslationController extends Controller
{
    /**
     * Create the translation of a type for one locale.
     *
     * @param  StoreTypeTranslationRequest  $request  Validated creation payload.
     * @param  Type  $type  Resolved via route-model binding.
     * @return mixed
     */
    public function store(StoreTypeTranslationRequest $request, Type $type)
    {
        return $this->back(
            SaveTypeTranslationCapability::class,
            SaveTypeTranslationParcel::fromArray([...$request->validated(), 'type_id' => $type->id]),
            TypeTranslationResource::class,
        );
    }

    /**
     * Update a translation of a type.
     *
     * @param  UpdateTypeTranslationRequest  $request  Validated update payload.
     * @param  Type  $type  Resolved via route-model binding.
     * @param  RuntimeTranslation  $typeTranslation  Resolved through the type (404 for another type's).
     * @return mixed
     */
    public function update(UpdateTypeTranslationRequest $request, Type $type, RuntimeTranslation $typeTranslation)
    {
        return $this->back(
            SaveTypeTranslationCapability::class,
            SaveTypeTranslationParcel::fromArray($request->validated())->setModel($typeTranslation),
            TypeTranslationResource::class,
        );
    }

    /**
     * Delete a translation of a type.
     *
     * @param  DestroyTypeTranslationRequest  $request  Validated deletion payload.
     * @param  Type  $type  Resolved via route-model binding.
     * @param  RuntimeTranslation  $typeTranslation  Resolved through the type (404 for another type's).
     * @return mixed
     */
    public function destroy(DestroyTypeTranslationRequest $request, Type $type, RuntimeTranslation $typeTranslation)
    {
        return $this->back(
            DestroyTypeTranslationCapability::class,
            DestroyTypeTranslationParcel::fromArray(['type_id' => $type->id])->setModel($typeTranslation),
        );
    }
}

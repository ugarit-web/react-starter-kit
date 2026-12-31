<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Http\Controllers\Type\Features;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\Taxonomy\Features\Type\SaveTypeFeature;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Type\Features\StoreTypeRequest;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Type\Features\UpdateTypeRequest;
use Ugarit\Artifacts\Taxonomy\Http\Resources\Type\TypeResource;
use Ugarit\Artifacts\Taxonomy\Models\Type;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Features\SaveTypeParcel;

/**
 * Handles the HTTP endpoints of the Type features: saving a type with its translations.
 */
class TypeController extends Controller
{
    /**
     * Create a type with its translations.
     *
     * @param  StoreTypeRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreTypeRequest $request)
    {
        return $this->back(SaveTypeFeature::class, SaveTypeParcel::fromArray($request->validated()), TypeResource::class);
    }

    /**
     * Update a type and its translations.
     *
     * @param  UpdateTypeRequest  $request  Validated update payload.
     * @param  Type  $type  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateTypeRequest $request, Type $type)
    {
        return $this->back(SaveTypeFeature::class, SaveTypeParcel::fromArray($request->validated())->setModel($type), TypeResource::class);
    }
}

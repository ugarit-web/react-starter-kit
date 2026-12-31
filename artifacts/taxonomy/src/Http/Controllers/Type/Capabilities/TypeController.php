<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Controllers\Type\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\CreateTypeCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\DestroyTypeCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\EditTypeCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\IndexTypesCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\SaveTypeCapability;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\ShowTypeCapability;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Type\Capabilities\DestroyTypeRequest;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Type\Capabilities\StoreTypeRequest;
use Ugarit\Artifacts\Taxonomy\Http\Requests\Type\Capabilities\UpdateTypeRequest;
use Ugarit\Artifacts\Taxonomy\Http\Resources\Type\TypeResource;
use Ugarit\Artifacts\Taxonomy\Models\Type;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\DestroyTypeParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\EditTypeParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\IndexTypeParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\SaveTypeParcel;
use Ugarit\Artifacts\Taxonomy\Parcels\Type\Capabilities\ShowTypeParcel;

/**
 * Handles the HTTP endpoints of the Type capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class TypeController extends Controller
{
    /**
     * List types, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexTypesCapability::class, IndexTypeParcel::fromQuery($request->query()), 'taxonomy::type/Index', TypeResource::class);
    }

    /**
     * Render the create type form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateTypeCapability::class, null, 'taxonomy::type/Create');
    }

    /**
     * Create a type.
     *
     * @param  StoreTypeRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreTypeRequest $request)
    {
        return $this->back(SaveTypeCapability::class, SaveTypeParcel::fromArray($request->validated()), TypeResource::class);
    }

    /**
     * Show a type.
     *
     * @param  Type  $type  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Type $type)
    {
        return $this->page(ShowTypeCapability::class, ShowTypeParcel::fromModel($type, true), 'taxonomy::type/Show', TypeResource::class);
    }

    /**
     * Render the edit form of a type.
     *
     * @param  Type  $type  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Type $type)
    {
        return $this->page(EditTypeCapability::class, EditTypeParcel::fromModel($type, true), 'taxonomy::type/Edit', TypeResource::class);
    }

    /**
     * Update a type.
     *
     * @param  UpdateTypeRequest  $request  Validated update payload.
     * @param  Type  $type  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateTypeRequest $request, Type $type)
    {
        return $this->back(SaveTypeCapability::class, SaveTypeParcel::fromArray($request->validated())->setModel($type), TypeResource::class);
    }

    /**
     * Delete a type, then go to the index (back when it fails).
     *
     * @param  DestroyTypeRequest  $request  Validated deletion payload.
     * @param  Type  $type  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyTypeRequest $request, Type $type)
    {
        return $this->toRoute(
            DestroyTypeCapability::class,
            DestroyTypeParcel::fromArray([...$request->validated(), 'id' => $type->id])->setModel($type),
            'type.index'
        );
    }
}

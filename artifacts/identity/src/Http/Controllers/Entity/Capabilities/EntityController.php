<?php

namespace Ugarit\Artifacts\Identity\Http\Controllers\Entity\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Identity\Capabilities\Entity\CreateEntityCapability;
use Ugarit\Artifacts\Identity\Capabilities\Entity\DestroyEntityCapability;
use Ugarit\Artifacts\Identity\Capabilities\Entity\EditEntityCapability;
use Ugarit\Artifacts\Identity\Capabilities\Entity\IndexEntitiesCapability;
use Ugarit\Artifacts\Identity\Capabilities\Entity\SaveEntityCapability;
use Ugarit\Artifacts\Identity\Capabilities\Entity\ShowEntityCapability;
use Ugarit\Artifacts\Identity\Http\Requests\Entity\Capabilities\DestroyEntityRequest;
use Ugarit\Artifacts\Identity\Http\Requests\Entity\Capabilities\StoreEntityRequest;
use Ugarit\Artifacts\Identity\Http\Requests\Entity\Capabilities\UpdateEntityRequest;
use Ugarit\Artifacts\Identity\Http\Resources\Entity\EntityResource;
use Ugarit\Artifacts\Identity\Models\Entity;
use Ugarit\Artifacts\Identity\Parcels\Entity\Capabilities\DestroyEntityParcel;
use Ugarit\Artifacts\Identity\Parcels\Entity\Capabilities\EditEntityParcel;
use Ugarit\Artifacts\Identity\Parcels\Entity\Capabilities\IndexEntityParcel;
use Ugarit\Artifacts\Identity\Parcels\Entity\Capabilities\SaveEntityParcel;
use Ugarit\Artifacts\Identity\Parcels\Entity\Capabilities\ShowEntityParcel;

/**
 * Handles the HTTP endpoints of the Entity capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class EntityController extends Controller
{
    /**
     * List entities, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexEntitiesCapability::class, IndexEntityParcel::fromQuery($request->query()), 'identity::entity/Index', EntityResource::class);
    }

    /**
     * Render the create entity form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateEntityCapability::class, null, 'identity::entity/Create');
    }

    /**
     * Create a entity.
     *
     * @param  StoreEntityRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreEntityRequest $request)
    {
        return $this->back(SaveEntityCapability::class, SaveEntityParcel::fromArray($request->validated()), EntityResource::class);
    }

    /**
     * Show a entity.
     *
     * @param  Entity  $entity  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Entity $entity)
    {
        return $this->page(ShowEntityCapability::class, ShowEntityParcel::fromModel($entity, true), 'identity::entity/Show', EntityResource::class);
    }

    /**
     * Render the edit form of a entity.
     *
     * @param  Entity  $entity  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Entity $entity)
    {
        return $this->page(EditEntityCapability::class, EditEntityParcel::fromModel($entity, true), 'identity::entity/Edit', EntityResource::class);
    }

    /**
     * Update a entity.
     *
     * @param  UpdateEntityRequest  $request  Validated update payload.
     * @param  Entity  $entity  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateEntityRequest $request, Entity $entity)
    {
        return $this->back(SaveEntityCapability::class, SaveEntityParcel::fromArray($request->validated())->setModel($entity), EntityResource::class);
    }

    /**
     * Delete a entity, then go to the index (back when it fails).
     *
     * @param  DestroyEntityRequest  $request  Validated deletion payload.
     * @param  Entity  $entity  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyEntityRequest $request, Entity $entity)
    {
        return $this->toRoute(
            DestroyEntityCapability::class,
            DestroyEntityParcel::fromArray([...$request->validated(), 'id' => $entity->id])->setModel($entity),
            'entity.index'
        );
    }
}

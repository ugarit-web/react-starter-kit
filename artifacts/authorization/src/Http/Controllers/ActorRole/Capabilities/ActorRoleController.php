<?php

namespace Ugarit\Artifacts\Authorization\Http\Controllers\ActorRole\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Authorization\Capabilities\ActorRole\CreateActorRoleCapability;
use Ugarit\Artifacts\Authorization\Capabilities\ActorRole\DestroyActorRoleCapability;
use Ugarit\Artifacts\Authorization\Capabilities\ActorRole\EditActorRoleCapability;
use Ugarit\Artifacts\Authorization\Capabilities\ActorRole\IndexActorRolesCapability;
use Ugarit\Artifacts\Authorization\Capabilities\ActorRole\SaveActorRoleCapability;
use Ugarit\Artifacts\Authorization\Capabilities\ActorRole\ShowActorRoleCapability;
use Ugarit\Artifacts\Authorization\Http\Requests\ActorRole\Capabilities\DestroyActorRoleRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\ActorRole\Capabilities\StoreActorRoleRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\ActorRole\Capabilities\UpdateActorRoleRequest;
use Ugarit\Artifacts\Authorization\Http\Resources\ActorRole\ActorRoleResource;
use Ugarit\Artifacts\Authorization\Models\ActorRole;
use Ugarit\Artifacts\Authorization\Parcels\ActorRole\Capabilities\DestroyActorRoleParcel;
use Ugarit\Artifacts\Authorization\Parcels\ActorRole\Capabilities\EditActorRoleParcel;
use Ugarit\Artifacts\Authorization\Parcels\ActorRole\Capabilities\IndexActorRoleParcel;
use Ugarit\Artifacts\Authorization\Parcels\ActorRole\Capabilities\SaveActorRoleParcel;
use Ugarit\Artifacts\Authorization\Parcels\ActorRole\Capabilities\ShowActorRoleParcel;

/**
 * Handles the HTTP endpoints of the ActorRole capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class ActorRoleController extends Controller
{
    /**
     * List actor roles, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexActorRolesCapability::class, IndexActorRoleParcel::fromQuery($request->query()), 'authorization::actor-role/Index', ActorRoleResource::class);
    }

    /**
     * Render the create actor role form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateActorRoleCapability::class, null, 'authorization::actor-role/Create');
    }

    /**
     * Create a actor role.
     *
     * @param  StoreActorRoleRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreActorRoleRequest $request)
    {
        return $this->back(SaveActorRoleCapability::class, SaveActorRoleParcel::fromArray($request->validated()), ActorRoleResource::class);
    }

    /**
     * Show a actor role.
     *
     * @param  ActorRole  $actorRole  Resolved via route-model binding.
     * @return mixed
     */
    public function show(ActorRole $actorRole)
    {
        return $this->page(ShowActorRoleCapability::class, ShowActorRoleParcel::fromModel($actorRole, true), 'authorization::actor-role/Show', ActorRoleResource::class);
    }

    /**
     * Render the edit form of a actor role.
     *
     * @param  ActorRole  $actorRole  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(ActorRole $actorRole)
    {
        return $this->page(EditActorRoleCapability::class, EditActorRoleParcel::fromModel($actorRole, true), 'authorization::actor-role/Edit', ActorRoleResource::class);
    }

    /**
     * Update a actor role.
     *
     * @param  UpdateActorRoleRequest  $request  Validated update payload.
     * @param  ActorRole  $actorRole  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateActorRoleRequest $request, ActorRole $actorRole)
    {
        return $this->back(SaveActorRoleCapability::class, SaveActorRoleParcel::fromArray($request->validated())->setModel($actorRole), ActorRoleResource::class);
    }

    /**
     * Delete a actor role, then go to the index (back when it fails).
     *
     * @param  DestroyActorRoleRequest  $request  Validated deletion payload.
     * @param  ActorRole  $actorRole  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyActorRoleRequest $request, ActorRole $actorRole)
    {
        return $this->toRoute(
            DestroyActorRoleCapability::class,
            DestroyActorRoleParcel::fromArray([...$request->validated(), 'id' => $actorRole->id])->setModel($actorRole),
            'actor-role.index'
        );
    }
}

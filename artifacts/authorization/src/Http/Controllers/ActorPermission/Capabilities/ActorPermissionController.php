<?php

namespace Ugarit\Artifacts\Authorization\Http\Controllers\ActorPermission\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Authorization\Capabilities\ActorPermission\CreateActorPermissionCapability;
use Ugarit\Artifacts\Authorization\Capabilities\ActorPermission\DestroyActorPermissionCapability;
use Ugarit\Artifacts\Authorization\Capabilities\ActorPermission\EditActorPermissionCapability;
use Ugarit\Artifacts\Authorization\Capabilities\ActorPermission\IndexActorPermissionsCapability;
use Ugarit\Artifacts\Authorization\Capabilities\ActorPermission\SaveActorPermissionCapability;
use Ugarit\Artifacts\Authorization\Capabilities\ActorPermission\ShowActorPermissionCapability;
use Ugarit\Artifacts\Authorization\Http\Requests\ActorPermission\Capabilities\DestroyActorPermissionRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\ActorPermission\Capabilities\StoreActorPermissionRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\ActorPermission\Capabilities\UpdateActorPermissionRequest;
use Ugarit\Artifacts\Authorization\Http\Resources\ActorPermission\ActorPermissionResource;
use Ugarit\Artifacts\Authorization\Models\ActorPermission;
use Ugarit\Artifacts\Authorization\Parcels\ActorPermission\Capabilities\DestroyActorPermissionParcel;
use Ugarit\Artifacts\Authorization\Parcels\ActorPermission\Capabilities\EditActorPermissionParcel;
use Ugarit\Artifacts\Authorization\Parcels\ActorPermission\Capabilities\IndexActorPermissionParcel;
use Ugarit\Artifacts\Authorization\Parcels\ActorPermission\Capabilities\SaveActorPermissionParcel;
use Ugarit\Artifacts\Authorization\Parcels\ActorPermission\Capabilities\ShowActorPermissionParcel;

/**
 * Handles the HTTP endpoints of the ActorPermission capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class ActorPermissionController extends Controller
{
    /**
     * List actor permissions, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexActorPermissionsCapability::class, IndexActorPermissionParcel::fromQuery($request->query()), 'authorization::actor-permission/Index', ActorPermissionResource::class);
    }

    /**
     * Render the create actor permission form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateActorPermissionCapability::class, null, 'authorization::actor-permission/Create');
    }

    /**
     * Create a actor permission.
     *
     * @param  StoreActorPermissionRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreActorPermissionRequest $request)
    {
        return $this->back(SaveActorPermissionCapability::class, SaveActorPermissionParcel::fromArray($request->validated()), ActorPermissionResource::class);
    }

    /**
     * Show a actor permission.
     *
     * @param  ActorPermission  $actorPermission  Resolved via route-model binding.
     * @return mixed
     */
    public function show(ActorPermission $actorPermission)
    {
        return $this->page(ShowActorPermissionCapability::class, ShowActorPermissionParcel::fromModel($actorPermission, true), 'authorization::actor-permission/Show', ActorPermissionResource::class);
    }

    /**
     * Render the edit form of a actor permission.
     *
     * @param  ActorPermission  $actorPermission  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(ActorPermission $actorPermission)
    {
        return $this->page(EditActorPermissionCapability::class, EditActorPermissionParcel::fromModel($actorPermission, true), 'authorization::actor-permission/Edit', ActorPermissionResource::class);
    }

    /**
     * Update a actor permission.
     *
     * @param  UpdateActorPermissionRequest  $request  Validated update payload.
     * @param  ActorPermission  $actorPermission  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateActorPermissionRequest $request, ActorPermission $actorPermission)
    {
        return $this->back(SaveActorPermissionCapability::class, SaveActorPermissionParcel::fromArray($request->validated())->setModel($actorPermission), ActorPermissionResource::class);
    }

    /**
     * Delete a actor permission, then go to the index (back when it fails).
     *
     * @param  DestroyActorPermissionRequest  $request  Validated deletion payload.
     * @param  ActorPermission  $actorPermission  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyActorPermissionRequest $request, ActorPermission $actorPermission)
    {
        return $this->toRoute(
            DestroyActorPermissionCapability::class,
            DestroyActorPermissionParcel::fromArray([...$request->validated(), 'id' => $actorPermission->id])->setModel($actorPermission),
            'actor-permission.index'
        );
    }
}

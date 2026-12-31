<?php

namespace Ugarit\Artifacts\Authorization\Http\Controllers\Role\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Authorization\Capabilities\Role\CreateRoleCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Role\DestroyRoleCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Role\EditRoleCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Role\IndexRolesCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Role\SaveRoleCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Role\ShowRoleCapability;
use Ugarit\Artifacts\Authorization\Http\Requests\Role\Capabilities\DestroyRoleRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\Role\Capabilities\StoreRoleRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\Role\Capabilities\UpdateRoleRequest;
use Ugarit\Artifacts\Authorization\Http\Resources\Role\RoleResource;
use Ugarit\Artifacts\Authorization\Models\Role;
use Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\DestroyRoleParcel;
use Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\EditRoleParcel;
use Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\IndexRoleParcel;
use Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\SaveRoleParcel;
use Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\ShowRoleParcel;

/**
 * Handles the HTTP endpoints of the Role capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class RoleController extends Controller
{
    /**
     * List roles, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexRolesCapability::class, IndexRoleParcel::fromQuery($request->query()), 'authorization::role/Index', RoleResource::class);
    }

    /**
     * Render the create role form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateRoleCapability::class, null, 'authorization::role/Create');
    }

    /**
     * Create a role.
     *
     * @param  StoreRoleRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreRoleRequest $request)
    {
        return $this->back(SaveRoleCapability::class, SaveRoleParcel::fromArray($request->validated()), RoleResource::class);
    }

    /**
     * Show a role.
     *
     * @param  Role  $role  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Role $role)
    {
        return $this->page(ShowRoleCapability::class, ShowRoleParcel::fromModel($role, true), 'authorization::role/Show', RoleResource::class);
    }

    /**
     * Render the edit form of a role.
     *
     * @param  Role  $role  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Role $role)
    {
        return $this->page(EditRoleCapability::class, EditRoleParcel::fromModel($role, true), 'authorization::role/Edit', RoleResource::class);
    }

    /**
     * Update a role.
     *
     * @param  UpdateRoleRequest  $request  Validated update payload.
     * @param  Role  $role  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateRoleRequest $request, Role $role)
    {
        return $this->back(SaveRoleCapability::class, SaveRoleParcel::fromArray($request->validated())->setModel($role), RoleResource::class);
    }

    /**
     * Delete a role, then go to the index (back when it fails).
     *
     * @param  DestroyRoleRequest  $request  Validated deletion payload.
     * @param  Role  $role  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyRoleRequest $request, Role $role)
    {
        return $this->toRoute(
            DestroyRoleCapability::class,
            DestroyRoleParcel::fromArray([...$request->validated(), 'id' => $role->id])->setModel($role),
            'role.index'
        );
    }
}

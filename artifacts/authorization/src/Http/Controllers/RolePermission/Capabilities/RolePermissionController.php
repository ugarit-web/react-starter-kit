<?php

namespace Ugarit\Artifacts\Authorization\Http\Controllers\RolePermission\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Authorization\Capabilities\RolePermission\CreateRolePermissionCapability;
use Ugarit\Artifacts\Authorization\Capabilities\RolePermission\DestroyRolePermissionCapability;
use Ugarit\Artifacts\Authorization\Capabilities\RolePermission\EditRolePermissionCapability;
use Ugarit\Artifacts\Authorization\Capabilities\RolePermission\IndexRolePermissionsCapability;
use Ugarit\Artifacts\Authorization\Capabilities\RolePermission\SaveRolePermissionCapability;
use Ugarit\Artifacts\Authorization\Capabilities\RolePermission\ShowRolePermissionCapability;
use Ugarit\Artifacts\Authorization\Http\Requests\RolePermission\Capabilities\DestroyRolePermissionRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\RolePermission\Capabilities\StoreRolePermissionRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\RolePermission\Capabilities\UpdateRolePermissionRequest;
use Ugarit\Artifacts\Authorization\Http\Resources\RolePermission\RolePermissionResource;
use Ugarit\Artifacts\Authorization\Models\RolePermission;
use Ugarit\Artifacts\Authorization\Parcels\RolePermission\Capabilities\DestroyRolePermissionParcel;
use Ugarit\Artifacts\Authorization\Parcels\RolePermission\Capabilities\EditRolePermissionParcel;
use Ugarit\Artifacts\Authorization\Parcels\RolePermission\Capabilities\IndexRolePermissionParcel;
use Ugarit\Artifacts\Authorization\Parcels\RolePermission\Capabilities\SaveRolePermissionParcel;
use Ugarit\Artifacts\Authorization\Parcels\RolePermission\Capabilities\ShowRolePermissionParcel;

/**
 * Handles the HTTP endpoints of the RolePermission capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class RolePermissionController extends Controller
{
    /**
     * List role permissions, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexRolePermissionsCapability::class, IndexRolePermissionParcel::fromQuery($request->query()), 'authorization::role-permission/Index', RolePermissionResource::class);
    }

    /**
     * Render the create role permission form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreateRolePermissionCapability::class, null, 'authorization::role-permission/Create');
    }

    /**
     * Create a role permission.
     *
     * @param  StoreRolePermissionRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreRolePermissionRequest $request)
    {
        return $this->back(SaveRolePermissionCapability::class, SaveRolePermissionParcel::fromArray($request->validated()), RolePermissionResource::class);
    }

    /**
     * Show a role permission.
     *
     * @param  RolePermission  $rolePermission  Resolved via route-model binding.
     * @return mixed
     */
    public function show(RolePermission $rolePermission)
    {
        return $this->page(ShowRolePermissionCapability::class, ShowRolePermissionParcel::fromModel($rolePermission, true), 'authorization::role-permission/Show', RolePermissionResource::class);
    }

    /**
     * Render the edit form of a role permission.
     *
     * @param  RolePermission  $rolePermission  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(RolePermission $rolePermission)
    {
        return $this->page(EditRolePermissionCapability::class, EditRolePermissionParcel::fromModel($rolePermission, true), 'authorization::role-permission/Edit', RolePermissionResource::class);
    }

    /**
     * Update a role permission.
     *
     * @param  UpdateRolePermissionRequest  $request  Validated update payload.
     * @param  RolePermission  $rolePermission  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateRolePermissionRequest $request, RolePermission $rolePermission)
    {
        return $this->back(SaveRolePermissionCapability::class, SaveRolePermissionParcel::fromArray($request->validated())->setModel($rolePermission), RolePermissionResource::class);
    }

    /**
     * Delete a role permission, then go to the index (back when it fails).
     *
     * @param  DestroyRolePermissionRequest  $request  Validated deletion payload.
     * @param  RolePermission  $rolePermission  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyRolePermissionRequest $request, RolePermission $rolePermission)
    {
        return $this->toRoute(
            DestroyRolePermissionCapability::class,
            DestroyRolePermissionParcel::fromArray([...$request->validated(), 'id' => $rolePermission->id])->setModel($rolePermission),
            'role-permission.index'
        );
    }
}

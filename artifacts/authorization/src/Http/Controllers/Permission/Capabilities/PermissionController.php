<?php

namespace Ugarit\Artifacts\Authorization\Http\Controllers\Permission\Capabilities;

use Heritage\Http\Request;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\CreatePermissionCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\DestroyPermissionCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\EditPermissionCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\IndexPermissionsCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\SavePermissionCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\ShowPermissionCapability;
use Ugarit\Artifacts\Authorization\Http\Requests\Permission\Capabilities\DestroyPermissionRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\Permission\Capabilities\StorePermissionRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\Permission\Capabilities\UpdatePermissionRequest;
use Ugarit\Artifacts\Authorization\Http\Resources\Permission\PermissionResource;
use Ugarit\Artifacts\Authorization\Models\Permission;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\DestroyPermissionParcel;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\EditPermissionParcel;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\IndexPermissionParcel;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\SavePermissionParcel;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\ShowPermissionParcel;

/**
 * Handles the HTTP endpoints of the Permission capabilities.
 *
 * Every endpoint answers JSON to clients expecting JSON (ResponderType::AUTO).
 */
class PermissionController extends Controller
{
    /**
     * List permissions, filtered, searched, sorted and paged by the query string.
     *
     * @param  Request  $request
     * @return mixed
     */
    public function index(Request $request)
    {
        return $this->page(IndexPermissionsCapability::class, IndexPermissionParcel::fromQuery($request->query()), 'authorization::permission/Index', PermissionResource::class);
    }

    /**
     * Render the create permission form.
     *
     * @return mixed
     */
    public function create()
    {
        return $this->page(CreatePermissionCapability::class, null, 'authorization::permission/Create');
    }

    /**
     * Create a permission.
     *
     * @param  StorePermissionRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StorePermissionRequest $request)
    {
        return $this->back(SavePermissionCapability::class, SavePermissionParcel::fromArray($request->validated()), PermissionResource::class);
    }

    /**
     * Show a permission.
     *
     * @param  Permission  $permission  Resolved via route-model binding.
     * @return mixed
     */
    public function show(Permission $permission)
    {
        return $this->page(ShowPermissionCapability::class, ShowPermissionParcel::fromModel($permission, true), 'authorization::permission/Show', PermissionResource::class);
    }

    /**
     * Render the edit form of a permission.
     *
     * @param  Permission  $permission  Resolved via route-model binding.
     * @return mixed
     */
    public function edit(Permission $permission)
    {
        return $this->page(EditPermissionCapability::class, EditPermissionParcel::fromModel($permission, true), 'authorization::permission/Edit', PermissionResource::class);
    }

    /**
     * Update a permission.
     *
     * @param  UpdatePermissionRequest  $request  Validated update payload.
     * @param  Permission  $permission  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdatePermissionRequest $request, Permission $permission)
    {
        return $this->back(SavePermissionCapability::class, SavePermissionParcel::fromArray($request->validated())->setModel($permission), PermissionResource::class);
    }

    /**
     * Delete a permission, then go to the index (back when it fails).
     *
     * @param  DestroyPermissionRequest  $request  Validated deletion payload.
     * @param  Permission  $permission  Resolved via route-model binding.
     * @return mixed
     */
    public function destroy(DestroyPermissionRequest $request, Permission $permission)
    {
        return $this->toRoute(
            DestroyPermissionCapability::class,
            DestroyPermissionParcel::fromArray([...$request->validated(), 'id' => $permission->id])->setModel($permission),
            'permission.index'
        );
    }
}

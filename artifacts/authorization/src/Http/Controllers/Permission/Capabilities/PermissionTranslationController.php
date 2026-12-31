<?php

namespace Ugarit\Artifacts\Authorization\Http\Controllers\Permission\Capabilities;

use Heritage\Database\Eloquent\RuntimeTranslation;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\Translation\DestroyPermissionTranslationCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\Translation\SavePermissionTranslationCapability;
use Ugarit\Artifacts\Authorization\Http\Requests\Permission\Capabilities\Translation\DestroyPermissionTranslationRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\Permission\Capabilities\Translation\StorePermissionTranslationRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\Permission\Capabilities\Translation\UpdatePermissionTranslationRequest;
use Ugarit\Artifacts\Authorization\Http\Resources\Permission\Translation\PermissionTranslationResource;
use Ugarit\Artifacts\Authorization\Models\Permission;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\Translation\DestroyPermissionTranslationParcel;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Capabilities\Translation\SavePermissionTranslationParcel;

/**
 * Handles the HTTP endpoints of the Permission translations, nested under their permission.
 */
class PermissionTranslationController extends Controller
{
    /**
     * Create the translation of a permission for one locale.
     *
     * @param  StorePermissionTranslationRequest  $request  Validated creation payload.
     * @param  Permission  $permission  Resolved via route-model binding.
     * @return mixed
     */
    public function store(StorePermissionTranslationRequest $request, Permission $permission)
    {
        return $this->back(
            SavePermissionTranslationCapability::class,
            SavePermissionTranslationParcel::fromArray([...$request->validated(), 'permission_id' => $permission->id]),
            PermissionTranslationResource::class,
        );
    }

    /**
     * Update a translation of a permission.
     *
     * @param  UpdatePermissionTranslationRequest  $request  Validated update payload.
     * @param  Permission  $permission  Resolved via route-model binding.
     * @param  RuntimeTranslation  $permissionTranslation  Resolved through the permission (404 for another permission's).
     * @return mixed
     */
    public function update(UpdatePermissionTranslationRequest $request, Permission $permission, RuntimeTranslation $permissionTranslation)
    {
        return $this->back(
            SavePermissionTranslationCapability::class,
            SavePermissionTranslationParcel::fromArray($request->validated())->setModel($permissionTranslation),
            PermissionTranslationResource::class,
        );
    }

    /**
     * Delete a translation of a permission.
     *
     * @param  DestroyPermissionTranslationRequest  $request  Validated deletion payload.
     * @param  Permission  $permission  Resolved via route-model binding.
     * @param  RuntimeTranslation  $permissionTranslation  Resolved through the permission (404 for another permission's).
     * @return mixed
     */
    public function destroy(DestroyPermissionTranslationRequest $request, Permission $permission, RuntimeTranslation $permissionTranslation)
    {
        return $this->back(
            DestroyPermissionTranslationCapability::class,
            DestroyPermissionTranslationParcel::fromArray(['permission_id' => $permission->id])->setModel($permissionTranslation),
        );
    }
}

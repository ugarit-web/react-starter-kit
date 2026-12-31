<?php

namespace Ugarit\Artifacts\Authorization\Http\Controllers\Role\Capabilities;

use Heritage\Database\Eloquent\RuntimeTranslation;
use Heritage\Routing\Controller;
use Ugarit\Artifacts\Authorization\Capabilities\Role\Translation\DestroyRoleTranslationCapability;
use Ugarit\Artifacts\Authorization\Capabilities\Role\Translation\SaveRoleTranslationCapability;
use Ugarit\Artifacts\Authorization\Http\Requests\Role\Capabilities\Translation\DestroyRoleTranslationRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\Role\Capabilities\Translation\StoreRoleTranslationRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\Role\Capabilities\Translation\UpdateRoleTranslationRequest;
use Ugarit\Artifacts\Authorization\Http\Resources\Role\Translation\RoleTranslationResource;
use Ugarit\Artifacts\Authorization\Models\Role;
use Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\Translation\DestroyRoleTranslationParcel;
use Ugarit\Artifacts\Authorization\Parcels\Role\Capabilities\Translation\SaveRoleTranslationParcel;

/**
 * Handles the HTTP endpoints of the Role translations, nested under their role.
 */
class RoleTranslationController extends Controller
{
    /**
     * Create the translation of a role for one locale.
     *
     * @param  StoreRoleTranslationRequest  $request  Validated creation payload.
     * @param  Role  $role  Resolved via route-model binding.
     * @return mixed
     */
    public function store(StoreRoleTranslationRequest $request, Role $role)
    {
        return $this->back(
            SaveRoleTranslationCapability::class,
            SaveRoleTranslationParcel::fromArray([...$request->validated(), 'role_id' => $role->id]),
            RoleTranslationResource::class,
        );
    }

    /**
     * Update a translation of a role.
     *
     * @param  UpdateRoleTranslationRequest  $request  Validated update payload.
     * @param  Role  $role  Resolved via route-model binding.
     * @param  RuntimeTranslation  $roleTranslation  Resolved through the role (404 for another role's).
     * @return mixed
     */
    public function update(UpdateRoleTranslationRequest $request, Role $role, RuntimeTranslation $roleTranslation)
    {
        return $this->back(
            SaveRoleTranslationCapability::class,
            SaveRoleTranslationParcel::fromArray($request->validated())->setModel($roleTranslation),
            RoleTranslationResource::class,
        );
    }

    /**
     * Delete a translation of a role.
     *
     * @param  DestroyRoleTranslationRequest  $request  Validated deletion payload.
     * @param  Role  $role  Resolved via route-model binding.
     * @param  RuntimeTranslation  $roleTranslation  Resolved through the role (404 for another role's).
     * @return mixed
     */
    public function destroy(DestroyRoleTranslationRequest $request, Role $role, RuntimeTranslation $roleTranslation)
    {
        return $this->back(
            DestroyRoleTranslationCapability::class,
            DestroyRoleTranslationParcel::fromArray(['role_id' => $role->id])->setModel($roleTranslation),
        );
    }
}

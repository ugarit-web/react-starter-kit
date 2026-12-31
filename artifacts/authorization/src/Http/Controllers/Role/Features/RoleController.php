<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Http\Controllers\Role\Features;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\Authorization\Features\Role\SaveRoleFeature;
use Ugarit\Artifacts\Authorization\Http\Requests\Role\Features\StoreRoleRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\Role\Features\UpdateRoleRequest;
use Ugarit\Artifacts\Authorization\Http\Resources\Role\RoleResource;
use Ugarit\Artifacts\Authorization\Models\Role;
use Ugarit\Artifacts\Authorization\Parcels\Role\Features\SaveRoleParcel;

/**
 * Handles the HTTP endpoints of the Role features: saving a role with its translations.
 */
class RoleController extends Controller
{
    /**
     * Create a role with its translations.
     *
     * @param  StoreRoleRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StoreRoleRequest $request)
    {
        return $this->back(SaveRoleFeature::class, SaveRoleParcel::fromArray($request->validated()), RoleResource::class);
    }

    /**
     * Update a role and its translations.
     *
     * @param  UpdateRoleRequest  $request  Validated update payload.
     * @param  Role  $role  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdateRoleRequest $request, Role $role)
    {
        return $this->back(SaveRoleFeature::class, SaveRoleParcel::fromArray($request->validated())->setModel($role), RoleResource::class);
    }
}

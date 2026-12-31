<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Http\Controllers\Permission\Features;

use Heritage\Routing\Controller;
use Ugarit\Artifacts\Authorization\Features\Permission\SavePermissionFeature;
use Ugarit\Artifacts\Authorization\Http\Requests\Permission\Features\StorePermissionRequest;
use Ugarit\Artifacts\Authorization\Http\Requests\Permission\Features\UpdatePermissionRequest;
use Ugarit\Artifacts\Authorization\Http\Resources\Permission\PermissionResource;
use Ugarit\Artifacts\Authorization\Models\Permission;
use Ugarit\Artifacts\Authorization\Parcels\Permission\Features\SavePermissionParcel;

/**
 * Handles the HTTP endpoints of the Permission features: saving a permission with its translations.
 */
class PermissionController extends Controller
{
    /**
     * Create a permission with its translations.
     *
     * @param  StorePermissionRequest  $request  Validated creation payload.
     * @return mixed
     */
    public function store(StorePermissionRequest $request)
    {
        return $this->back(SavePermissionFeature::class, SavePermissionParcel::fromArray($request->validated()), PermissionResource::class);
    }

    /**
     * Update a permission and its translations.
     *
     * @param  UpdatePermissionRequest  $request  Validated update payload.
     * @param  Permission  $permission  Resolved via route-model binding.
     * @return mixed
     */
    public function update(UpdatePermissionRequest $request, Permission $permission)
    {
        return $this->back(SavePermissionFeature::class, SavePermissionParcel::fromArray($request->validated())->setModel($permission), PermissionResource::class);
    }
}

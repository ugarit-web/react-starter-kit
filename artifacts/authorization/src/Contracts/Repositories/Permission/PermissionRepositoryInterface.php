<?php

namespace Ugarit\Artifacts\Authorization\Contracts\Repositories\Permission;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Authorization\Models\Permission;

/**
 * Repository contract of Permission, injected into its capabilities and bound to
 * PermissionRepository by convention.
 *
 * @extends ModelRepositoryInterface<Permission>
 */
interface PermissionRepositoryInterface extends ModelRepositoryInterface
{
    //
}

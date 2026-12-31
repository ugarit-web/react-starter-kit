<?php

namespace Ugarit\Artifacts\Authorization\Repositories\RolePermission;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\RolePermission\RolePermissionRepositoryInterface;
use Ugarit\Artifacts\Authorization\Models\RolePermission;

/**
 * Persistence of RolePermission records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<RolePermission>
 */
class RolePermissionRepository extends ModelRepository implements RolePermissionRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  RolePermission  $model
     */
    public function __construct(RolePermission $model)
    {
        parent::__construct($model);
    }
}

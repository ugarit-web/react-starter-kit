<?php

namespace Ugarit\Artifacts\Authorization\Repositories\Permission;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\Permission\PermissionRepositoryInterface;
use Ugarit\Artifacts\Authorization\Models\Permission;

/**
 * Persistence of Permission records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<Permission>
 */
class PermissionRepository extends ModelRepository implements PermissionRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Permission  $model
     */
    public function __construct(Permission $model)
    {
        parent::__construct($model);
    }
}

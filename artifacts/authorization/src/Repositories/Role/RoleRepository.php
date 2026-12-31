<?php

namespace Ugarit\Artifacts\Authorization\Repositories\Role;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\Role\RoleRepositoryInterface;
use Ugarit\Artifacts\Authorization\Models\Role;

/**
 * Persistence of Role records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<Role>
 */
class RoleRepository extends ModelRepository implements RoleRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Role  $model
     */
    public function __construct(Role $model)
    {
        parent::__construct($model);
    }
}

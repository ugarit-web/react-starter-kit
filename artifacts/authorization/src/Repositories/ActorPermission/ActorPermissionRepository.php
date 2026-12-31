<?php

namespace Ugarit\Artifacts\Authorization\Repositories\ActorPermission;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\ActorPermission\ActorPermissionRepositoryInterface;
use Ugarit\Artifacts\Authorization\Models\ActorPermission;

/**
 * Persistence of ActorPermission records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<ActorPermission>
 */
class ActorPermissionRepository extends ModelRepository implements ActorPermissionRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  ActorPermission  $model
     */
    public function __construct(ActorPermission $model)
    {
        parent::__construct($model);
    }

    /**
     * Eager-load actor, permission, and context entity relations for readable table labels.
     *
     * @return \Heritage\Database\Eloquent\Builder
     */
    public function query(): \Heritage\Database\Eloquent\Builder
    {
        return parent::query()->with([
            'actor',
            'permission',
            ...\Ugarit\Artifacts\Identity\Support\EntityLabelResolver::eagerLoads('context'),
        ]);
    }
}

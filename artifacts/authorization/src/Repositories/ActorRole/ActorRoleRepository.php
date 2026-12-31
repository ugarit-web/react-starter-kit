<?php

namespace Ugarit\Artifacts\Authorization\Repositories\ActorRole;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\ActorRole\ActorRoleRepositoryInterface;
use Ugarit\Artifacts\Authorization\Models\ActorRole;

/**
 * Persistence of ActorRole records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<ActorRole>
 */
class ActorRoleRepository extends ModelRepository implements ActorRoleRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  ActorRole  $model
     */
    public function __construct(ActorRole $model)
    {
        parent::__construct($model);
    }

    /**
     * Eager-load actor, role, and context entity relations for readable table labels.
     *
     * @return \Heritage\Database\Eloquent\Builder
     */
    public function query(): \Heritage\Database\Eloquent\Builder
    {
        return parent::query()->with([
            'actor',
            'role',
            ...\Ugarit\Artifacts\Identity\Support\EntityLabelResolver::eagerLoads('context'),
        ]);
    }
}

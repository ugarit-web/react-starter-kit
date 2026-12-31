<?php

namespace Ugarit\Artifacts\Identity\Repositories\Entity;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Identity\Contracts\Repositories\Entity\EntityRepositoryInterface;
use Ugarit\Artifacts\Identity\Models\Entity;

/**
 * Persistence of Entity records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<Entity>
 */
class EntityRepository extends ModelRepository implements EntityRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Entity  $model
     */
    public function __construct(Entity $model)
    {
        parent::__construct($model);
    }

    /**
     * Eager-load related display sources so entity listings expose human-readable labels
     * without N+1 queries.
     *
     * @return \Heritage\Database\Eloquent\Builder<Entity>
     */
    public function query(): \Heritage\Database\Eloquent\Builder
    {
        return parent::query()->with([
            'entityType',
            'user',
            'store',
            'actors',
        ]);
    }
}

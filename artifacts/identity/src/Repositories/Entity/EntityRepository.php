<?php

namespace Ugarit\Artifacts\Identity\Repositories\Entity;

use Heritage\Database\Eloquent\Builder;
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
     */
    public function __construct(Entity $model)
    {
        parent::__construct($model);
    }

    /**
     * Eager-load related display sources so entity listings expose human-readable labels
     * without N+1 queries.
     *
     * @return Builder<Entity>
     */
    public function query(): Builder
    {
        $relations = [
            'entityType',
            'user',
            'actors',
        ];

        // Only eager-load the store relation when the optional Stores artifact is installed.
        if (class_exists(\Ugarit\Artifacts\Stores\Models\Store::class)) {
            $relations[] = 'store';
        }

        return parent::query()->with($relations);
    }
}

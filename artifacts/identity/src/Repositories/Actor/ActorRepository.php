<?php

namespace Ugarit\Artifacts\Identity\Repositories\Actor;

use Heritage\Database\Eloquent\Builder;
use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Identity\Contracts\Repositories\Actor\ActorRepositoryInterface;
use Ugarit\Artifacts\Identity\Models\Actor;

/**
 * Persistence of Actor records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<Actor>
 */
class ActorRepository extends ModelRepository implements ActorRepositoryInterface
{
    /**
     * Create a new repository instance.
     */
    public function __construct(Actor $model)
    {
        parent::__construct($model);
    }

    /**
     * Eager-load related display sources so actor tables and details render
     * human-readable labels for entity, context, and actor type without N+1 queries.
     *
     * @return Builder<Actor>
     */
    public function query(): Builder
    {
        $relations = [
            'entity.user',
            'entity.actors',
            'entity.entityType',
            'context.user',
            'context.actors',
            'context.entityType',
            'actorType',
        ];

        // Only eager-load store relations when the optional Stores artifact is installed.
        if (class_exists(\Ugarit\Artifacts\Stores\Models\Store::class)) {
            $relations[] = 'entity.store';
            $relations[] = 'context.store';
        }

        return parent::query()->with($relations);
    }
}

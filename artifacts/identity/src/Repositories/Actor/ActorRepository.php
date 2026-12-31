<?php

namespace Ugarit\Artifacts\Identity\Repositories\Actor;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Identity\Contracts\Repositories\Actor\ActorRepositoryInterface;
use Ugarit\Artifacts\Identity\Models\Actor;

use Ugarit\Artifacts\Identity\Parcels\Actor\Capabilities\SaveActorParcel;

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
     *
     * @param  Actor  $model
     */
    public function __construct(Actor $model)
    {
        parent::__construct($model);
    }

    /**
     * Eager-load related display sources so actor tables and details render
     * human-readable labels for entity, context, and actor type without N+1 queries.
     *
     * @return \Heritage\Database\Eloquent\Builder<Actor>
     */
    public function query(): \Heritage\Database\Eloquent\Builder
    {
        return parent::query()->with([
            'entity.user',
            'entity.store',
            'entity.actors',
            'entity.entityType',
            'context.user',
            'context.store',
            'context.actors',
            'context.entityType',
            'actorType',
        ]);
    }
}

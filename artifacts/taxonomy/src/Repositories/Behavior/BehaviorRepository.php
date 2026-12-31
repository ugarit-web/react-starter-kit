<?php

namespace Ugarit\Artifacts\Taxonomy\Repositories\Behavior;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Behavior\BehaviorRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Models\Behavior;

/**
 * Persistence of Behavior records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<Behavior>
 */
class BehaviorRepository extends ModelRepository implements BehaviorRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Behavior  $model
     */
    public function __construct(Behavior $model)
    {
        parent::__construct($model);
    }
}

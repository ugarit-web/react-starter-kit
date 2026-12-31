<?php

namespace Ugarit\Artifacts\Taxonomy\Repositories\Group;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Group\GroupRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Models\Group;

/**
 * Persistence of Group records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<Group>
 */
class GroupRepository extends ModelRepository implements GroupRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Group  $model
     */
    public function __construct(Group $model)
    {
        parent::__construct($model);
    }
}

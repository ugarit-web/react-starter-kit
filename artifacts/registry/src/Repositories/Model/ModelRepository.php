<?php

namespace Ugarit\Artifacts\Registry\Repositories\Model;

use Heritage\Repositories\ModelRepository as BaseRepository;
use Ugarit\Artifacts\Registry\Contracts\Repositories\Model\ModelRepositoryInterface;
use Ugarit\Artifacts\Registry\Models\Model;

/**
 * Persistence of Model records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<Model>
 */
class ModelRepository extends BaseRepository implements ModelRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Model  $model
     */
    public function __construct(Model $model)
    {
        parent::__construct($model);
    }
}

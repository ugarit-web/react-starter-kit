<?php

namespace Ugarit\Artifacts\Taxonomy\Repositories\Classification;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Classification\ClassificationRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Models\Classification;

/**
 * Persistence of Classification records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<Classification>
 */
class ClassificationRepository extends ModelRepository implements ClassificationRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Classification  $model
     */
    public function __construct(Classification $model)
    {
        parent::__construct($model);
    }
}

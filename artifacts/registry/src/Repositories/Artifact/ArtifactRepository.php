<?php

namespace Ugarit\Artifacts\Registry\Repositories\Artifact;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Registry\Contracts\Repositories\Artifact\ArtifactRepositoryInterface;
use Ugarit\Artifacts\Registry\Models\Artifact;

/**
 * Persistence of Artifact records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<Artifact>
 */
class ArtifactRepository extends ModelRepository implements ArtifactRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Artifact  $model
     */
    public function __construct(Artifact $model)
    {
        parent::__construct($model);
    }
}

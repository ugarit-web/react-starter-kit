<?php

namespace Ugarit\Artifacts\Registry\Contracts\Repositories\Model;

use Heritage\Contracts\Repositories\ModelRepositoryInterface as BaseRepositoryInterface;
use Ugarit\Artifacts\Registry\Models\Model;

/**
 * Repository contract of Model, injected into its capabilities and bound to
 * ModelRepository by convention.
 *
 * @extends ModelRepositoryInterface<Model>
 */
interface ModelRepositoryInterface extends BaseRepositoryInterface
{
    //
}

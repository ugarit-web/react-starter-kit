<?php

namespace Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Classification;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Models\Classification;

/**
 * Repository contract of Classification, injected into its capabilities and bound to
 * ClassificationRepository by convention.
 *
 * @extends ModelRepositoryInterface<Classification>
 */
interface ClassificationRepositoryInterface extends ModelRepositoryInterface
{
    //
}

<?php

namespace Ugarit\Artifacts\Identity\Contracts\Repositories\Entity;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Identity\Models\Entity;

/**
 * Repository contract of Entity, injected into its capabilities and bound to
 * EntityRepository by convention.
 *
 * @extends ModelRepositoryInterface<Entity>
 */
interface EntityRepositoryInterface extends ModelRepositoryInterface
{
    //
}

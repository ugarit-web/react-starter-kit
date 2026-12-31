<?php

namespace Ugarit\Artifacts\Authorization\Contracts\Repositories\Role;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Authorization\Models\Role;

/**
 * Repository contract of Role, injected into its capabilities and bound to
 * RoleRepository by convention.
 *
 * @extends ModelRepositoryInterface<Role>
 */
interface RoleRepositoryInterface extends ModelRepositoryInterface
{
    //
}

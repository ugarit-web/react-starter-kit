<?php

namespace Ugarit\Artifacts\Authentication\Contracts\Repositories\LoginAudit;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;

/**
 * Repository contract of LoginAudit, injected into its capabilities and bound to
 * LoginAuditRepository by convention.
 *
 * @extends ModelRepositoryInterface<LoginAudit>
 */
interface LoginAuditRepositoryInterface extends ModelRepositoryInterface
{
    //
}

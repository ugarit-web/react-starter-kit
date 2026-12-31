<?php

namespace Ugarit\Artifacts\Authentication\Repositories\LoginAudit;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\LoginAudit\LoginAuditRepositoryInterface;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;

/**
 * Persistence of LoginAudit records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<LoginAudit>
 */
class LoginAuditRepository extends ModelRepository implements LoginAuditRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  LoginAudit  $model
     */
    public function __construct(LoginAudit $model)
    {
        parent::__construct($model);
    }
}

<?php

namespace Ugarit\Artifacts\Authentication\Repositories\Credential;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\Credential\CredentialRepositoryInterface;
use Ugarit\Artifacts\Authentication\Models\Credential;

/**
 * Persistence of Credential records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<Credential>
 */
class CredentialRepository extends ModelRepository implements CredentialRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Credential  $model
     */
    public function __construct(Credential $model)
    {
        parent::__construct($model);
    }

    /**
     * Eager-load user and credentialType relations for readable table labels.
     *
     * @return \Heritage\Database\Eloquent\Builder
     */
    public function query(): \Heritage\Database\Eloquent\Builder
    {
        return parent::query()->with([
            'user',
            'credentialType',
        ]);
    }
}

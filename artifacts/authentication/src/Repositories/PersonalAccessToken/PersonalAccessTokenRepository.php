<?php

namespace Ugarit\Artifacts\Authentication\Repositories\PersonalAccessToken;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Authentication\Contracts\Repositories\PersonalAccessToken\PersonalAccessTokenRepositoryInterface;
use Ugarit\Artifacts\Authentication\Models\PersonalAccessToken;

/**
 * Persistence of PersonalAccessToken records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<PersonalAccessToken>
 */
class PersonalAccessTokenRepository extends ModelRepository implements PersonalAccessTokenRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  PersonalAccessToken  $model
     */
    public function __construct(PersonalAccessToken $model)
    {
        parent::__construct($model);
    }

    /**
     * Eager-load tokenable morph relation for readable table labels.
     *
     * @return \Heritage\Database\Eloquent\Builder
     */
    public function query(): \Heritage\Database\Eloquent\Builder
    {
        return parent::query()->with(['tokenable']);
    }
}

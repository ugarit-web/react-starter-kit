<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Repositories\Statistic;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Company\Contracts\Repositories\Statistic\StatisticRepositoryInterface;
use Ugarit\Artifacts\Company\Models\Statistic\Statistic;

/**
 * Repository implementation for Statistic persistence operations.
 *
 * @extends ModelRepository<Statistic>
 */
class StatisticRepository extends ModelRepository implements StatisticRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param Statistic $model Statistic Eloquent model instance.
     */
    public function __construct(Statistic $model)
    {
        parent::__construct($model);
    }
}

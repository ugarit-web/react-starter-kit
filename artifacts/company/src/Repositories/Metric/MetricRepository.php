<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Repositories\Metric;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Company\Contracts\Repositories\Metric\MetricRepositoryInterface;
use Ugarit\Artifacts\Company\Models\Metric\Metric;

/**
 * Repository implementation for Metric persistence operations.
 *
 * @extends ModelRepository<Metric>
 */
class MetricRepository extends ModelRepository implements MetricRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param Metric $model Metric Eloquent model instance.
     */
    public function __construct(Metric $model)
    {
        parent::__construct($model);
    }
}

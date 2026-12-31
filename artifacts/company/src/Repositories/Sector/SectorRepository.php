<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Repositories\Sector;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Company\Contracts\Repositories\Sector\SectorRepositoryInterface;
use Ugarit\Artifacts\Company\Models\Sector\Sector;

/**
 * Repository implementation for Sector persistence operations.
 *
 * @extends ModelRepository<Sector>
 */
class SectorRepository extends ModelRepository implements SectorRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param Sector $model Sector Eloquent model instance.
     */
    public function __construct(Sector $model)
    {
        parent::__construct($model);
    }
}

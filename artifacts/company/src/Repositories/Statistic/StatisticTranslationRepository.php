<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Repositories\Statistic;

use Heritage\Database\Eloquent\Model;
use Heritage\Repositories\TranslationRepository;
use Ugarit\Artifacts\Company\Contracts\Repositories\Statistic\StatisticTranslationRepositoryInterface;
use Ugarit\Artifacts\Company\Models\Statistic\Statistic;

/**
 * Repository implementation for StatisticTranslation persistence operations, addressed by locale code.
 */
class StatisticTranslationRepository extends TranslationRepository implements StatisticTranslationRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Model|null  $model  Translation model instance; defaults to the Statistic translation model.
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model ?? (new Statistic)->newTranslation());
    }
}

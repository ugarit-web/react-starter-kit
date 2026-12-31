<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Repositories\Sector;

use Heritage\Database\Eloquent\Model;
use Heritage\Repositories\TranslationRepository;
use Ugarit\Artifacts\Company\Contracts\Repositories\Sector\SectorTranslationRepositoryInterface;
use Ugarit\Artifacts\Company\Models\Sector\Sector;

/**
 * Repository implementation for SectorTranslation persistence operations, addressed by locale code.
 */
class SectorTranslationRepository extends TranslationRepository implements SectorTranslationRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Model|null  $model  Translation model instance; defaults to the Sector translation model.
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model ?? (new Sector)->newTranslation());
    }
}

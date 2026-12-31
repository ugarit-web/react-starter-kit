<?php

namespace Ugarit\Artifacts\Company\Repositories\Branch;

use Heritage\Database\Eloquent\Model;
use Heritage\Repositories\TranslationRepository;
use Ugarit\Artifacts\Company\Contracts\Repositories\Branch\BranchTranslationRepositoryInterface;
use Ugarit\Artifacts\Company\Models\Branch;

/**
 * Repository implementation for BranchTranslation persistence operations, addressed by locale code.
 */
class BranchTranslationRepository extends TranslationRepository implements BranchTranslationRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Model|null  $model  Translation model instance; defaults to the Branch translation model.
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model ?? (new Branch)->newTranslation());
    }
}

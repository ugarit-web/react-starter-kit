<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Repositories\Model;

use Heritage\Database\Eloquent\Model;
use Heritage\Repositories\TranslationRepository;
use Ugarit\Artifacts\Registry\Contracts\Repositories\Model\ModelTranslationRepositoryInterface;
use Ugarit\Artifacts\Registry\Models\Model;

/**
 * Persistence of Model translations, addressed by locale code: saving upserts the
 * translation of a model and locale.
 */
class ModelTranslationRepository extends TranslationRepository implements ModelTranslationRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Model|null  $model  Translation model instance; defaults to the Model translation model.
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model ?? (new Model)->newTranslation());
    }
}

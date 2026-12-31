<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Repositories\Group;

use Heritage\Database\Eloquent\Model;
use Heritage\Repositories\TranslationRepository;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Group\GroupTranslationRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Models\Group;

/**
 * Persistence of Group translations, addressed by locale code: saving upserts the
 * translation of a group and locale.
 */
class GroupTranslationRepository extends TranslationRepository implements GroupTranslationRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Model|null  $model  Translation model instance; defaults to the Group translation model.
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model ?? (new Group)->newTranslation());
    }
}

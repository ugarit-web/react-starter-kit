<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Repositories\Permission;

use Heritage\Database\Eloquent\Model;
use Heritage\Repositories\TranslationRepository;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\Permission\PermissionTranslationRepositoryInterface;
use Ugarit\Artifacts\Authorization\Models\Permission;

/**
 * Persistence of Permission translations, addressed by locale code: saving upserts the
 * translation of a permission and locale.
 */
class PermissionTranslationRepository extends TranslationRepository implements PermissionTranslationRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Model|null  $model  Translation model instance; defaults to the Permission translation model.
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model ?? (new Permission)->newTranslation());
    }
}

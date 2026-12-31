<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Repositories\Role;

use Heritage\Database\Eloquent\Model;
use Heritage\Repositories\TranslationRepository;
use Ugarit\Artifacts\Authorization\Contracts\Repositories\Role\RoleTranslationRepositoryInterface;
use Ugarit\Artifacts\Authorization\Models\Role;

/**
 * Persistence of Role translations, addressed by locale code: saving upserts the
 * translation of a role and locale.
 */
class RoleTranslationRepository extends TranslationRepository implements RoleTranslationRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Model|null  $model  Translation model instance; defaults to the Role translation model.
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model ?? (new Role)->newTranslation());
    }
}

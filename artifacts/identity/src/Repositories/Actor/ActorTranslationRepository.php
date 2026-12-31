<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Repositories\Actor;

use Heritage\Database\Eloquent\Model;
use Heritage\Repositories\TranslationRepository;
use Ugarit\Artifacts\Identity\Contracts\Repositories\Actor\ActorTranslationRepositoryInterface;
use Ugarit\Artifacts\Identity\Models\Actor;

/**
 * Persistence of Actor translations, addressed by locale code: saving upserts the
 * translation of a actor and locale.
 */
class ActorTranslationRepository extends TranslationRepository implements ActorTranslationRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Model|null  $model  Translation model instance; defaults to the Actor translation model.
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model ?? (new Actor)->newTranslation());
    }
}

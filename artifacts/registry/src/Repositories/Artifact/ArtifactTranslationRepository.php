<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Repositories\Artifact;

use Heritage\Database\Eloquent\Model;
use Heritage\Repositories\TranslationRepository;
use Ugarit\Artifacts\Registry\Contracts\Repositories\Artifact\ArtifactTranslationRepositoryInterface;
use Ugarit\Artifacts\Registry\Models\Artifact;

/**
 * Persistence of Artifact translations, addressed by locale code: saving upserts the
 * translation of a artifact and locale.
 */
class ArtifactTranslationRepository extends TranslationRepository implements ArtifactTranslationRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Model|null  $model  Translation model instance; defaults to the Artifact translation model.
     */
    public function __construct(?Model $model = null)
    {
        parent::__construct($model ?? (new Artifact)->newTranslation());
    }
}

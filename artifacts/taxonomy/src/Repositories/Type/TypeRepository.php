<?php

namespace Ugarit\Artifacts\Taxonomy\Repositories\Type;

use Heritage\Repositories\ModelRepository;
use Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Type\TypeRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Persistence of Type records.
 *
 * Override query() to eager-load relations on every read, and add filter{Name}() methods to
 * change how browse() applies a filter.
 *
 * @extends ModelRepository<Type>
 */
class TypeRepository extends ModelRepository implements TypeRepositoryInterface
{
    /**
     * Create a new repository instance.
     *
     * @param  Type  $model
     */
    public function __construct(Type $model)
    {
        parent::__construct($model);
    }

    /**
     * Locate a taxonomy type record by target model and slug.
     *
     * @param string $model
     * @param string $slug
     * @return Type|null
     */
    public function findByModelAndSlug(string $model, string $slug): ?Type
    {
        /** @var Type|null $type */
        $type = $this->query()->where('model', $model)->where('slug', $slug)->first();

        return $type;
    }

    /**
     * Retrieve the first canonical type record registered for a model.
     *
     * @param string $model
     * @return Type|null
     */
    public function findFirstForModel(string $model): ?Type
    {
        /** @var Type|null $type */
        $type = $this->query()->where('model', $model)->first();

        return $type;
    }
}

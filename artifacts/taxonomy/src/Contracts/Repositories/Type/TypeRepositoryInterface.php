<?php

namespace Ugarit\Artifacts\Taxonomy\Contracts\Repositories\Type;

use Heritage\Contracts\Repositories\ModelRepositoryInterface;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Repository contract of Type, injected into its capabilities and bound to
 * TypeRepository by convention.
 *
 * @extends ModelRepositoryInterface<Type>
 */
interface TypeRepositoryInterface extends ModelRepositoryInterface
{
    /**
     * Locate a taxonomy type record by target model and slug.
     *
     * @param string $model
     * @param string $slug
     * @return Type|null
     */
    public function findByModelAndSlug(string $model, string $slug): ?Type;

    /**
     * Retrieve the first canonical type record registered for a model.
     *
     * @param string $model
     * @return Type|null
     */
    public function findFirstForModel(string $model): ?Type;
}

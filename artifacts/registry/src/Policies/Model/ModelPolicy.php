<?php

namespace Ugarit\Artifacts\Registry\Policies\Model;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Registry\Models\Model;

/**
 * Who may do what with Model records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class ModelPolicy
{
    /**
     * List Model records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a Model.
     *
     * @param  Actor  $actor
     * @param  Model  $model
     * @return bool
     */
    public function view(Actor $actor, Model $model): bool
    {
        return true;
    }

    /**
     * Create a Model.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a Model.
     *
     * @param  Actor  $actor
     * @param  Model  $model
     * @return bool
     */
    public function update(Actor $actor, Model $model): bool
    {
        return true;
    }

    /**
     * Save a Model: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Model|null  $model
     * @return bool
     */
    public function save(Actor $actor, ?Model $model = null): bool
    {
        return $model === null ? $this->create($actor) : $this->update($actor, $model);
    }

    /**
     * Delete a Model.
     *
     * @param  Actor  $actor
     * @param  Model  $model
     * @return bool
     */
    public function delete(Actor $actor, Model $model): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Model.
     *
     * @param  Actor  $actor
     * @param  Model  $model
     * @return bool
     */
    public function restore(Actor $actor, Model $model): bool
    {
        return true;
    }

    /**
     * Permanently delete a Model.
     *
     * @param  Actor  $actor
     * @param  Model  $model
     * @return bool
     */
    public function forceDelete(Actor $actor, Model $model): bool
    {
        return true;
    }

    /**
     * Add, edit or delete the translations of Model records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function translate(Actor $actor): bool
    {
        return true;
    }
}

<?php

namespace Ugarit\Artifacts\Identity\Policies\Entity;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Identity\Models\Entity;

/**
 * Who may do what with Entity records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class EntityPolicy
{
    /**
     * List Entity records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a Entity.
     *
     * @param  Actor  $actor
     * @param  Entity  $entity
     * @return bool
     */
    public function view(Actor $actor, Entity $entity): bool
    {
        return true;
    }

    /**
     * Create a Entity.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a Entity.
     *
     * @param  Actor  $actor
     * @param  Entity  $entity
     * @return bool
     */
    public function update(Actor $actor, Entity $entity): bool
    {
        return true;
    }

    /**
     * Save a Entity: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Entity|null  $entity
     * @return bool
     */
    public function save(Actor $actor, ?Entity $entity = null): bool
    {
        return $entity === null ? $this->create($actor) : $this->update($actor, $entity);
    }

    /**
     * Delete a Entity.
     *
     * @param  Actor  $actor
     * @param  Entity  $entity
     * @return bool
     */
    public function delete(Actor $actor, Entity $entity): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Entity.
     *
     * @param  Actor  $actor
     * @param  Entity  $entity
     * @return bool
     */
    public function restore(Actor $actor, Entity $entity): bool
    {
        return true;
    }

    /**
     * Permanently delete a Entity.
     *
     * @param  Actor  $actor
     * @param  Entity  $entity
     * @return bool
     */
    public function forceDelete(Actor $actor, Entity $entity): bool
    {
        return true;
    }
}

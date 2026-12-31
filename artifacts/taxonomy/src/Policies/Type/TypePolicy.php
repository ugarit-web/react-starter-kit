<?php

namespace Ugarit\Artifacts\Taxonomy\Policies\Type;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Who may do what with Type records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class TypePolicy
{
    /**
     * List Type records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a Type.
     *
     * @param  Actor  $actor
     * @param  Type  $type
     * @return bool
     */
    public function view(Actor $actor, Type $type): bool
    {
        return true;
    }

    /**
     * Create a Type.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a Type.
     *
     * @param  Actor  $actor
     * @param  Type  $type
     * @return bool
     */
    public function update(Actor $actor, Type $type): bool
    {
        return true;
    }

    /**
     * Save a Type: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Type|null  $type
     * @return bool
     */
    public function save(Actor $actor, ?Type $type = null): bool
    {
        return $type === null ? $this->create($actor) : $this->update($actor, $type);
    }

    /**
     * Delete a Type.
     *
     * @param  Actor  $actor
     * @param  Type  $type
     * @return bool
     */
    public function delete(Actor $actor, Type $type): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Type.
     *
     * @param  Actor  $actor
     * @param  Type  $type
     * @return bool
     */
    public function restore(Actor $actor, Type $type): bool
    {
        return true;
    }

    /**
     * Permanently delete a Type.
     *
     * @param  Actor  $actor
     * @param  Type  $type
     * @return bool
     */
    public function forceDelete(Actor $actor, Type $type): bool
    {
        return true;
    }

    /**
     * Add, edit or delete the translations of Type records.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function translate(Actor $actor): bool
    {
        return true;
    }
}

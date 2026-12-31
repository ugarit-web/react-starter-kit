<?php

namespace Ugarit\Artifacts\Identity\Policies\Actor;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Identity\Models\Actor as ActorModel;

/**
 * Who may do what with Actor records: the abilities its capabilities declare with #[Authorize].
 *
 * Every ability is granted until it is restricted here.
 */
class ActorPolicy
{
    /**
     * List Actor records.
     *
     * @param  Actor  $actor  The authenticated actor performing the request.
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View an Actor record.
     *
     * @param  Actor  $actor  The authenticated actor performing the request.
     * @param  ActorModel  $target  The target Actor record being viewed.
     * @return bool
     */
    public function view(Actor $actor, ActorModel $target): bool
    {
        return true;
    }

    /**
     * Create an Actor record.
     *
     * @param  Actor  $actor  The authenticated actor performing the request.
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update an Actor record.
     *
     * @param  Actor  $actor  The authenticated actor performing the request.
     * @param  ActorModel  $target  The target Actor record being updated.
     * @return bool
     */
    public function update(Actor $actor, ActorModel $target): bool
    {
        return true;
    }

    /**
     * Save an Actor record: create it, or update the given one.
     *
     * @param  Actor  $actor  The authenticated actor performing the request.
     * @param  ActorModel|null  $target  The existing Actor record to update, or null to create.
     * @return bool
     */
    public function save(Actor $actor, ?ActorModel $target = null): bool
    {
        return $target === null ? $this->create($actor) : $this->update($actor, $target);
    }

    /**
     * Delete an Actor record.
     *
     * @param  Actor  $actor  The authenticated actor performing the request.
     * @param  ActorModel  $target  The target Actor record being deleted.
     * @return bool
     */
    public function delete(Actor $actor, ActorModel $target): bool
    {
        return true;
    }

    /**
     * Restore a soft-deleted Actor record.
     *
     * @param  Actor  $actor  The authenticated actor performing the request.
     * @param  ActorModel  $target  The target Actor record being restored.
     * @return bool
     */
    public function restore(Actor $actor, ActorModel $target): bool
    {
        return true;
    }

    /**
     * Permanently delete an Actor record.
     *
     * @param  Actor  $actor  The authenticated actor performing the request.
     * @param  ActorModel  $target  The target Actor record being permanently deleted.
     * @return bool
     */
    public function forceDelete(Actor $actor, ActorModel $target): bool
    {
        return true;
    }

    /**
     * Add, edit or delete the translations of Actor records.
     *
     * @param  Actor  $actor  The authenticated actor performing the request.
     * @return bool
     */
    public function translate(Actor $actor): bool
    {
        return true;
    }
}

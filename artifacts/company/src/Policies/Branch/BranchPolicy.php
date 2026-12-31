<?php

namespace Ugarit\Artifacts\Company\Policies\Branch;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Company\Models\Branch;

/**
 * Who may do what with branches; the abilities the Branch capabilities and features declare with #[Authorize].
 */
class BranchPolicy
{
    /**
     * List branches.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * View a branch.
     *
     * @param  Actor  $actor
     * @param  Branch  $branch
     * @return bool
     */
    public function view(Actor $actor, Branch $branch): bool
    {
        return true;
    }

    /**
     * Create a branch.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Update a branch.
     *
     * @param  Actor  $actor
     * @param  Branch  $branch
     * @return bool
     */
    public function update(Actor $actor, Branch $branch): bool
    {
        return true;
    }

    /**
     * Save a branch: create it, or update the given one.
     *
     * @param  Actor  $actor
     * @param  Branch|null  $branch
     * @return bool
     */
    public function save(Actor $actor, ?Branch $branch = null): bool
    {
        return $branch === null ? $this->create($actor) : $this->update($actor, $branch);
    }

    /**
     * Delete a branch.
     *
     * @param  Actor  $actor
     * @param  Branch  $branch
     * @return bool
     */
    public function delete(Actor $actor, Branch $branch): bool
    {
        return true;
    }

    /**
     * Add, change or remove branch translations.
     *
     * @param  Actor  $actor
     * @return bool
     */
    public function translate(Actor $actor): bool
    {
        return true;
    }
}

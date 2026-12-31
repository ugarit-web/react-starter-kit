<?php

namespace Ugarit\Artifacts\Company\Policies\Statistic\Services;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Company\Models\Statistic\Statistic;

/**
 * Authorization policy for Statistic service operations.
 *
 * Defines access rules for actors interacting with Statistic models.
 * Currently permissive; intended to be refined with role/permission logic.
 */
class StatisticPolicy
{
    /**
     * Determine whether the actor can view any statistics.
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can view a specific statistic.
     */
    public function view(Actor $actor, Statistic $statistic): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can create statistics.
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can update a statistic.
     */
    public function update(Actor $actor, Statistic $statistic): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can delete a statistic.
     */
    public function delete(Actor $actor, Statistic $statistic): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can restore a soft-deleted statistic.
     */
    public function restore(Actor $actor, Statistic $statistic): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can permanently delete a statistic.
     */
    public function forceDelete(Actor $actor, Statistic $statistic): bool
    {
        return true;
    }
}

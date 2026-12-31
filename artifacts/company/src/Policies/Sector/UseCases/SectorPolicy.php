<?php

namespace Ugarit\Artifacts\Company\Policies\Sector\UseCases;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Company\Models\Sector\Sector;

/**
 * Authorization policy for Sector use case operations.
 *
 * Defines access rules for actors executing application-layer
 * use cases related to Sector entities.
 *
 * Currently permissive; intended to be refined with
 * role-based or permission-based checks.
 */
class SectorPolicy
{
    /**
     * Determine whether the actor can view any sectors.
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can view a specific sector.
     */
    public function view(Actor $actor, Sector $sector): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can create a sector.
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can update a sector.
     */
    public function update(Actor $actor, Sector $sector): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can delete a sector.
     */
    public function delete(Actor $actor, Sector $sector): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can restore a soft-deleted sector.
     */
    public function restore(Actor $actor, Sector $sector): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can permanently delete a sector.
     */
    public function forceDelete(Actor $actor, Sector $sector): bool
    {
        return true;
    }
}

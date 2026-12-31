<?php

namespace Ugarit\Artifacts\Company\Policies\Sector\Services;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Company\Models\Sector\Sector;

/**
 * Authorization policy for Sector service operations.
 *
 * Defines access rules for actors interacting with Sector models.
 * Currently permissive; intended to be refined with role/permission logic.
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
     * Determine whether the actor can create sectors.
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

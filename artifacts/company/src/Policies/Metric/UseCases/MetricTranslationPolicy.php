<?php

namespace Ugarit\Artifacts\Company\Policies\Metric\UseCases;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Company\Models\Metric\Metric;

/**
 * Authorization policy for Metric translation use cases.
 *
 * Defines access rules for actors executing operations
 * related to Metric translation records.
 *
 * Currently permissive; intended to be replaced with
 * role/permission checks.
 */
class MetricTranslationPolicy
{
    /**
     * Determine whether the actor can view any translations.
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can view a translation.
     */
    public function view(Actor $actor, Metric $metric): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can create a translation.
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can update a translation.
     */
    public function update(Actor $actor, Metric $metric): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can delete a translation.
     */
    public function delete(Actor $actor, Metric $metric): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can restore a translation.
     */
    public function restore(Actor $actor, Metric $metric): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can permanently delete a translation.
     */
    public function forceDelete(Actor $actor, Metric $metric): bool
    {
        return true;
    }
}

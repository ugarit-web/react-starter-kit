<?php

namespace Ugarit\Artifacts\Company\Policies\Metric\Services;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Company\Models\Metric\Metric;

/**
 * Authorization policy for Metric service operations.
 *
 * Defines access rules for actors interacting with Metric models.
 * Currently permissive; intended to be refined with role/permission logic.
 */
class MetricPolicy
{
    /**
     * Determine whether the actor can view any metrics.
     */
    public function viewAny(Actor $actor): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can view a specific metric.
     */
    public function view(Actor $actor, Metric $metric): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can create metrics.
     */
    public function create(Actor $actor): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can update a metric.
     */
    public function update(Actor $actor, Metric $metric): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can delete a metric.
     */
    public function delete(Actor $actor, Metric $metric): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can restore a soft-deleted metric.
     */
    public function restore(Actor $actor, Metric $metric): bool
    {
        return true;
    }

    /**
     * Determine whether the actor can permanently delete a metric.
     */
    public function forceDelete(Actor $actor, Metric $metric): bool
    {
        return true;
    }
}

<?php

namespace Ugarit\Artifacts\Company\Policies\Metric\UseCases;

use Heritage\Contracts\Auth\Actor;
use Ugarit\Artifacts\Company\Models\Metric\Metric;

/**
 * Authorization policy for Metric use case operations.
 *
 * Defines access rules for actors executing application-layer
 * use cases related to Metric entities.
 *
 * Currently permissive; intended to be refined with
 * role-based or permission-based checks.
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
     * Determine whether the actor can create a metric.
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

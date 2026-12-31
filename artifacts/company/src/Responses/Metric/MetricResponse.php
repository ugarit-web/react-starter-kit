<?php

namespace Ugarit\Artifacts\Company\Responses\Metric;


use Heritage\Responses\Response;
use Heritage\Responses\Outcome;

/**
 * Base response class for all Metric-related operations.
 *
 * Supplies shared linguistic context and routing identifiers
 * used consistently across success and error responses.
 *
 * Context values are flattened to allow direct usage
 * inside Laravel translation placeholders.
 */
abstract readonly class MetricResponse extends Response
{
    /**
     * Default contextual data injected into all Metric responses.
     *
     * Provides consistent entity naming and routing metadata
     * across the entire Metric module.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        return [
            // Generic entity label for simple feedback messages.
            'model' => trans('company::metric.name'),

            // Singular entity name.
            'model_singular' => trans('company::metric.singular'),

            // Plural entity name.
            'model_plural' => trans('company::metric.plural'),

            // Definite plural form (useful for Arabic phrasing).
            'model_plural_definite' => trans('company::metric.plural_definite'),

            // Base route identifier for Metric resources.
            'routeBase' => 'metric',
        ];
    }
}

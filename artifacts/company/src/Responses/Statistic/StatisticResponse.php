<?php

namespace Ugarit\Artifacts\Company\Responses\Statistic;


use Heritage\Responses\Response;
use Heritage\Responses\Outcome;

/**
 * Base response class for all Statistic-related operations.
 *
 * Supplies shared linguistic context and routing identifiers
 * used consistently across success and error responses.
 *
 * Context values are flattened to allow direct usage
 * inside Laravel translation placeholders.
 */
abstract readonly class StatisticResponse extends Response
{
    /**
     * Default contextual data injected into all Statistic responses.
     *
     * Provides consistent entity naming and routing metadata
     * across the entire Statistic module.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        return [
            // Generic entity label for simple feedback messages.
            'model' => trans('company::statistic.name'),

            // Singular entity name.
            'model_singular' => trans('company::statistic.singular'),

            // Plural entity name.
            'model_plural' => trans('company::statistic.plural'),

            // Definite plural form (useful for Arabic phrasing).
            'model_plural_definite' => trans('company::statistic.plural_definite'),

            // Base route identifier for Statistic resources.
            'routeBase' => 'statistic',
        ];
    }
}

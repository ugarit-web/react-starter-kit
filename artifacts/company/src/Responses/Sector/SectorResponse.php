<?php

namespace Ugarit\Artifacts\Company\Responses\Sector;


use Heritage\Responses\Response;
use Heritage\Responses\Outcome;

/**
 * Base response class for all Sector-related operations.
 *
 * Supplies shared linguistic context and routing identifiers
 * used consistently across success and error responses.
 *
 * Context values are flattened to allow direct usage
 * inside Laravel translation placeholders.
 */
abstract readonly class SectorResponse extends Response
{
    /**
     * Default contextual data injected into all Sector responses.
     *
     * Provides consistent entity naming and routing metadata
     * across the entire Sector module.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        return [
            // Generic entity label for simple feedback messages.
            'model' => trans('company::sector.name'),

            // Singular entity name.
            'model_singular' => trans('company::sector.singular'),

            // Plural entity name.
            'model_plural' => trans('company::sector.plural'),

            // Definite plural form (useful for Arabic phrasing).
            'model_plural_definite' => trans('company::sector.plural_definite'),

            // Base route identifier for Sector resources.
            'routeBase' => 'sector',
        ];
    }
}

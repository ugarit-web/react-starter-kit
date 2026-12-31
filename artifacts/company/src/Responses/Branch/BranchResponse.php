<?php

namespace Ugarit\Artifacts\Company\Responses\Branch;


use Heritage\Responses\Response;
use Heritage\Outcomes\Outcome;

/**
 * Base response class for all Branch-related operations.
 *
 * Supplies shared linguistic context and routing identifiers
 * used consistently across success and error responses.
 *
 * Context values are flattened to allow direct usage
 * inside Laravel translation placeholders.
 */
abstract readonly class BranchResponse extends Response
{
    /**
     * Default contextual data injected into all Branch responses.
     *
     * Provides consistent entity naming and routing metadata
     * across the entire Branch module.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        return [
            // Generic entity label for simple feedback messages.
            'model' => trans('company::branch.name'),

            // Singular entity name.
            'model_singular' => trans('company::branch.singular'),

            // Plural entity name.
            'model_plural' => trans('company::branch.plural'),

            // Definite plural form (useful for Arabic phrasing).
            'model_plural_definite' => trans('company::branch.plural_definite'),

            // Base route identifier for Branch resources.
            'routeBase' => 'branch',
        ];
    }
}


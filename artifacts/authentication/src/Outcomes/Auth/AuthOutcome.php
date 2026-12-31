<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Outcomes\Auth;

use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Authentication\Models\Auth;

/**
 * The outcome of the Auth capabilities.
 *
 * Supplies the Auth placeholders of the feedback messages, naming the record from the data.
 */
readonly class AuthOutcome extends Outcome
{
    /**
     * The Auth placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('authentication::auth.name'),
            'model_singular' => trans('authentication::auth.singular'),
            'model_plural' => trans('authentication::auth.plural'),
            'model_plural_definite' => trans('authentication::auth.plural_definite'),
            'routeBase' => 'auth',
            'entity' => $subject instanceof Auth ? $subject->getRouteKey() : null,
        ];
    }
}

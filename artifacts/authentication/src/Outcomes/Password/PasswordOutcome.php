<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Outcomes\Password;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Authentication\Enums\Password\Capabilities\SavePasswordResult;
use Ugarit\Artifacts\Authentication\Models\Password;

/**
 * The outcome of the Password capabilities.
 *
 * Supplies the Password placeholders of the feedback messages, naming the record from the data.
 */
readonly class PasswordOutcome extends Outcome
{
    /**
     * The Password placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('authentication::password.name'),
            'model_singular' => trans('authentication::password.singular'),
            'model_plural' => trans('authentication::password.plural'),
            'model_plural_definite' => trans('authentication::password.plural_definite'),
            'routeBase' => 'password',
            'entity' => $subject instanceof Password ? $subject->getRouteKey() : null,
        ];
    }

    /**
     * Offer to view the record once it is saved.
     *
     * @return array<int, Action>
     */
    public function actions(): array
    {
        $subject = $this->subject();

        if ($this->result !== SavePasswordResult::SUCCESS || ! $subject instanceof Password) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('password.show', $subject), __('actions.view')),
        ];
    }
}

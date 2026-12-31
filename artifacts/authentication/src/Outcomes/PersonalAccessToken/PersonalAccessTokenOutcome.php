<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Outcomes\PersonalAccessToken;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Authentication\Enums\PersonalAccessToken\Capabilities\SavePersonalAccessTokenResult;
use Ugarit\Artifacts\Authentication\Models\PersonalAccessToken;

/**
 * The outcome of the PersonalAccessToken capabilities.
 *
 * Supplies the PersonalAccessToken placeholders of the feedback messages, naming the record from the data.
 */
readonly class PersonalAccessTokenOutcome extends Outcome
{
    /**
     * The PersonalAccessToken placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('authentication::personal_access_token.name'),
            'model_singular' => trans('authentication::personal_access_token.singular'),
            'model_plural' => trans('authentication::personal_access_token.plural'),
            'model_plural_definite' => trans('authentication::personal_access_token.plural_definite'),
            'routeBase' => 'personal-access-token',
            'entity' => $subject instanceof PersonalAccessToken ? $subject->getRouteKey() : null,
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

        if ($this->result !== SavePersonalAccessTokenResult::SUCCESS || ! $subject instanceof PersonalAccessToken) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('personal-access-token.show', $subject), __('actions.view')),
        ];
    }
}

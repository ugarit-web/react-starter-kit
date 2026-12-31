<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Outcomes\Credential;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Authentication\Enums\Credential\Capabilities\SaveCredentialResult;
use Ugarit\Artifacts\Authentication\Models\Credential;

/**
 * The outcome of the Credential capabilities.
 *
 * Supplies the Credential placeholders of the feedback messages, naming the record from the data.
 */
readonly class CredentialOutcome extends Outcome
{
    /**
     * The Credential placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('authentication::credential.name'),
            'model_singular' => trans('authentication::credential.singular'),
            'model_plural' => trans('authentication::credential.plural'),
            'model_plural_definite' => trans('authentication::credential.plural_definite'),
            'routeBase' => 'credential',
            'entity' => $subject instanceof Credential ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveCredentialResult::SUCCESS || ! $subject instanceof Credential) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('credential.show', $subject), __('actions.view')),
        ];
    }
}

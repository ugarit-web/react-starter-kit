<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Contacts\Outcomes\Contact;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Contacts\Enums\Contact\Capabilities\SaveContactResult;
use Ugarit\Artifacts\Contacts\Models\Contact;

/**
 * The outcome of the Contact capabilities.
 *
 * Supplies the Contact placeholders of the feedback messages, naming the record from the data.
 */
readonly class ContactOutcome extends Outcome
{
    /**
     * The Contact placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('contacts::contact.name'),
            'model_singular' => trans('contacts::contact.singular'),
            'model_plural' => trans('contacts::contact.plural'),
            'model_plural_definite' => trans('contacts::contact.plural_definite'),
            'routeBase' => 'contact',
            'entity' => $subject instanceof Contact ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveContactResult::SUCCESS || ! $subject instanceof Contact) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('contact.show', $subject), __('actions.view')),
        ];
    }
}

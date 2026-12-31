<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Outcomes\Actor;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Identity\Enums\Actor\Capabilities\SaveActorResult;
use Ugarit\Artifacts\Identity\Models\Actor;

/**
 * The outcome of the Actor capabilities.
 *
 * Supplies the Actor placeholders of the feedback messages, naming the record from the data.
 */
readonly class ActorOutcome extends Outcome
{
    /**
     * The Actor placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('identity::actor.name'),
            'model_singular' => trans('identity::actor.singular'),
            'model_plural' => trans('identity::actor.plural'),
            'model_plural_definite' => trans('identity::actor.plural_definite'),
            'routeBase' => 'actor',
            'entity' => $subject instanceof Actor ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveActorResult::SUCCESS || ! $subject instanceof Actor) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('actor.show', $subject), __('actions.view')),
        ];
    }
}

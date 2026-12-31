<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Outcomes\Behavior;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Taxonomy\Enums\Behavior\Capabilities\SaveBehaviorResult;
use Ugarit\Artifacts\Taxonomy\Models\Behavior;

/**
 * The outcome of the Behavior capabilities.
 *
 * Supplies the Behavior placeholders of the feedback messages, naming the record from the data.
 */
readonly class BehaviorOutcome extends Outcome
{
    /**
     * The Behavior placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('taxonomy::behavior.name'),
            'model_singular' => trans('taxonomy::behavior.singular'),
            'model_plural' => trans('taxonomy::behavior.plural'),
            'model_plural_definite' => trans('taxonomy::behavior.plural_definite'),
            'routeBase' => 'behavior',
            'entity' => $subject instanceof Behavior ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveBehaviorResult::SUCCESS || ! $subject instanceof Behavior) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('behavior.show', $subject), __('actions.view')),
        ];
    }
}

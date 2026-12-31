<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Registry\Outcomes\Model;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Registry\Enums\Model\Capabilities\SaveModelResult;
use Ugarit\Artifacts\Registry\Models\Model;

/**
 * The outcome of the Model capabilities.
 *
 * Supplies the Model placeholders of the feedback messages, naming the record from the data.
 */
readonly class ModelOutcome extends Outcome
{
    /**
     * The Model placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('registry::model.name'),
            'model_singular' => trans('registry::model.singular'),
            'model_plural' => trans('registry::model.plural'),
            'model_plural_definite' => trans('registry::model.plural_definite'),
            'routeBase' => 'model',
            'entity' => $subject instanceof Model ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveModelResult::SUCCESS || ! $subject instanceof Model) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('model.show', $subject), __('actions.view')),
        ];
    }
}

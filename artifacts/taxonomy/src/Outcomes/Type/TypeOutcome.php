<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Outcomes\Type;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Taxonomy\Enums\Type\Capabilities\SaveTypeResult;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * The outcome of the Type capabilities.
 *
 * Supplies the Type placeholders of the feedback messages, naming the record from the data.
 */
readonly class TypeOutcome extends Outcome
{
    /**
     * The Type placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('taxonomy::type.name'),
            'model_singular' => trans('taxonomy::type.singular'),
            'model_plural' => trans('taxonomy::type.plural'),
            'model_plural_definite' => trans('taxonomy::type.plural_definite'),
            'routeBase' => 'type',
            'entity' => $subject instanceof Type ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveTypeResult::SUCCESS || ! $subject instanceof Type) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('type.show', $subject), __('actions.view')),
        ];
    }
}

<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Outcomes\Entity;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Identity\Enums\Entity\Capabilities\SaveEntityResult;
use Ugarit\Artifacts\Identity\Models\Entity;

/**
 * The outcome of the Entity capabilities.
 *
 * Supplies the Entity placeholders of the feedback messages, naming the record from the data.
 */
readonly class EntityOutcome extends Outcome
{
    /**
     * The Entity placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('identity::entity.name'),
            'model_singular' => trans('identity::entity.singular'),
            'model_plural' => trans('identity::entity.plural'),
            'model_plural_definite' => trans('identity::entity.plural_definite'),
            'routeBase' => 'entity',
            'entity' => $subject instanceof Entity ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveEntityResult::SUCCESS || ! $subject instanceof Entity) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('entity.show', $subject), __('actions.view')),
        ];
    }
}

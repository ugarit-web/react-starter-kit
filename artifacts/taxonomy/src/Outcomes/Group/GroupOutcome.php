<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Taxonomy\Outcomes\Group;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Taxonomy\Enums\Group\Capabilities\SaveGroupResult;
use Ugarit\Artifacts\Taxonomy\Models\Group;

/**
 * The outcome of the Group capabilities.
 *
 * Supplies the Group placeholders of the feedback messages, naming the record from the data.
 */
readonly class GroupOutcome extends Outcome
{
    /**
     * The Group placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('taxonomy::group.name'),
            'model_singular' => trans('taxonomy::group.singular'),
            'model_plural' => trans('taxonomy::group.plural'),
            'model_plural_definite' => trans('taxonomy::group.plural_definite'),
            'routeBase' => 'group',
            'entity' => $subject instanceof Group ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveGroupResult::SUCCESS || ! $subject instanceof Group) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('group.show', $subject), __('actions.view')),
        ];
    }
}

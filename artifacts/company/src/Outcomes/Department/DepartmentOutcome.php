<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Outcomes\Department;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Company\Enums\Department\Capabilities\SaveDepartmentResult;
use Ugarit\Artifacts\Company\Models\Department;

/**
 * The outcome of every Department capability.
 *
 * Supplies the Department placeholders of the feedback messages, naming the entity from the data,
 * and the follow-up action of a saved department.
 */
readonly class DepartmentOutcome extends Outcome
{
    /**
     * The Department placeholders: model names, route base and the department carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('company::department.name'),
            'model_singular' => trans('company::department.singular'),
            'model_plural' => trans('company::department.plural'),
            'model_plural_definite' => trans('company::department.plural_definite'),
            'routeBase' => 'department',
            'entity' => $subject instanceof Department ? $subject->slug : null,
        ];
    }

    /**
     * Offer to view the department once it is saved.
     *
     * @return array<int, Action>
     */
    public function actions(): array
    {
        $subject = $this->subject();

        if ($this->result !== SaveDepartmentResult::SUCCESS || ! $subject instanceof Department) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('department.show', $subject->id), __('actions.view')),
        ];
    }
}

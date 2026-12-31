<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Outcomes\Role;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Authorization\Enums\Role\Capabilities\SaveRoleResult;
use Ugarit\Artifacts\Authorization\Models\Role;

/**
 * The outcome of the Role capabilities.
 *
 * Supplies the Role placeholders of the feedback messages, naming the record from the data.
 */
readonly class RoleOutcome extends Outcome
{
    /**
     * The Role placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('authorization::role.name'),
            'model_singular' => trans('authorization::role.singular'),
            'model_plural' => trans('authorization::role.plural'),
            'model_plural_definite' => trans('authorization::role.plural_definite'),
            'routeBase' => 'role',
            'entity' => $subject instanceof Role ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveRoleResult::SUCCESS || ! $subject instanceof Role) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('role.show', $subject), __('actions.view')),
        ];
    }
}

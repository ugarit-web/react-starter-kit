<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Outcomes\RolePermission;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Authorization\Enums\RolePermission\Capabilities\SaveRolePermissionResult;
use Ugarit\Artifacts\Authorization\Models\RolePermission;

/**
 * The outcome of the RolePermission capabilities.
 *
 * Supplies the RolePermission placeholders of the feedback messages, naming the record from the data.
 */
readonly class RolePermissionOutcome extends Outcome
{
    /**
     * The RolePermission placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('authorization::role_permission.name'),
            'model_singular' => trans('authorization::role_permission.singular'),
            'model_plural' => trans('authorization::role_permission.plural'),
            'model_plural_definite' => trans('authorization::role_permission.plural_definite'),
            'routeBase' => 'role-permission',
            'entity' => $subject instanceof RolePermission ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveRolePermissionResult::SUCCESS || ! $subject instanceof RolePermission) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('role-permission.show', $subject), __('actions.view')),
        ];
    }
}

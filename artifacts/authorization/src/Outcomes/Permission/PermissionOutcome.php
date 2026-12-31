<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Outcomes\Permission;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Authorization\Enums\Permission\Capabilities\SavePermissionResult;
use Ugarit\Artifacts\Authorization\Models\Permission;

/**
 * The outcome of the Permission capabilities.
 *
 * Supplies the Permission placeholders of the feedback messages, naming the record from the data.
 */
readonly class PermissionOutcome extends Outcome
{
    /**
     * The Permission placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('authorization::permission.name'),
            'model_singular' => trans('authorization::permission.singular'),
            'model_plural' => trans('authorization::permission.plural'),
            'model_plural_definite' => trans('authorization::permission.plural_definite'),
            'routeBase' => 'permission',
            'entity' => $subject instanceof Permission ? $subject->getRouteKey() : null,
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

        if ($this->result !== SavePermissionResult::SUCCESS || ! $subject instanceof Permission) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('permission.show', $subject), __('actions.view')),
        ];
    }
}

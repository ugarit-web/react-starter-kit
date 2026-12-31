<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Outcomes\ActorPermission;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Authorization\Enums\ActorPermission\Capabilities\SaveActorPermissionResult;
use Ugarit\Artifacts\Authorization\Models\ActorPermission;

/**
 * The outcome of the ActorPermission capabilities.
 *
 * Supplies the ActorPermission placeholders of the feedback messages, naming the record from the data.
 */
readonly class ActorPermissionOutcome extends Outcome
{
    /**
     * The ActorPermission placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('authorization::actor_permission.name'),
            'model_singular' => trans('authorization::actor_permission.singular'),
            'model_plural' => trans('authorization::actor_permission.plural'),
            'model_plural_definite' => trans('authorization::actor_permission.plural_definite'),
            'routeBase' => 'actor-permission',
            'entity' => $subject instanceof ActorPermission ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveActorPermissionResult::SUCCESS || ! $subject instanceof ActorPermission) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('actor-permission.show', $subject), __('actions.view')),
        ];
    }
}

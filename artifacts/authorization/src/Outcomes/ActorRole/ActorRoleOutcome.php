<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authorization\Outcomes\ActorRole;

use Heritage\Actions\Action;
use Heritage\Outcomes\Outcome;
use Ugarit\Artifacts\Authorization\Enums\ActorRole\Capabilities\SaveActorRoleResult;
use Ugarit\Artifacts\Authorization\Models\ActorRole;

/**
 * The outcome of the ActorRole capabilities.
 *
 * Supplies the ActorRole placeholders of the feedback messages, naming the record from the data.
 */
readonly class ActorRoleOutcome extends Outcome
{
    /**
     * The ActorRole placeholders: model names, route base and the record carried by the outcome.
     *
     * @return array<string, mixed>
     */
    protected function defaultContext(): array
    {
        $subject = $this->subject();

        return [
            'model' => trans('authorization::actor_role.name'),
            'model_singular' => trans('authorization::actor_role.singular'),
            'model_plural' => trans('authorization::actor_role.plural'),
            'model_plural_definite' => trans('authorization::actor_role.plural_definite'),
            'routeBase' => 'actor-role',
            'entity' => $subject instanceof ActorRole ? $subject->getRouteKey() : null,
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

        if ($this->result !== SaveActorRoleResult::SUCCESS || ! $subject instanceof ActorRole) {
            return parent::actions();
        }

        return [
            ...parent::actions(),
            Action::redirect(route('actor-role.show', $subject), __('actions.view')),
        ];
    }
}

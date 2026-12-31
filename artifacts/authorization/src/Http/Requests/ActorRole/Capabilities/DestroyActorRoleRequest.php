<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\ActorRole\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Authorization\Capabilities\ActorRole\DestroyActorRoleCapability;
use Ugarit\Artifacts\Authorization\Models\ActorRole;

/**
 * Validates the deletion of a actor role, confirmed by typing its expires at.
 */
#[ForAction(DestroyActorRoleCapability::class)]
class DestroyActorRoleRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * expires at of the actor role being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $actorRole = $this->route('actor_role');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($actorRole instanceof ActorRole ? [(string) $actorRole->expires_at] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

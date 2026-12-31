<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\ActorPermission\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Authorization\Capabilities\ActorPermission\DestroyActorPermissionCapability;
use Ugarit\Artifacts\Authorization\Models\ActorPermission;

/**
 * Validates the deletion of a actor permission, confirmed by typing its expires at.
 */
#[ForAction(DestroyActorPermissionCapability::class)]
class DestroyActorPermissionRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * expires at of the actor permission being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $actorPermission = $this->route('actor_permission');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($actorPermission instanceof ActorPermission ? [(string) $actorPermission->expires_at] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

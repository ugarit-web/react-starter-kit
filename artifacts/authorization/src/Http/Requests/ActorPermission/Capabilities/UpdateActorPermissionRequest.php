<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\ActorPermission\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authorization\Capabilities\ActorPermission\SaveActorPermissionCapability;

/**
 * Validates payload for UpdateActorPermissionRequest.
 */
#[ForAction(SaveActorPermissionCapability::class)]
class UpdateActorPermissionRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'actor_id' => 'required|integer|exists:actors,id',
            'permission_id' => 'required|integer|exists:permissions,id',
            'context_id' => 'nullable|integer',
            'is_granted' => 'required|boolean',
            'expires_at' => 'nullable|date',
        ];
    }
}

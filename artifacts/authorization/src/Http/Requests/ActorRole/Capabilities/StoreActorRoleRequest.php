<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\ActorRole\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authorization\Capabilities\ActorRole\SaveActorRoleCapability;

/**
 * Validates payload for StoreActorRoleRequest.
 */
#[ForAction(SaveActorRoleCapability::class)]
class StoreActorRoleRequest extends FormRequest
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
            'role_id' => 'required|integer|exists:roles,id',
            'context_id' => 'nullable|integer',
            'expires_at' => 'nullable|date',
        ];
    }
}

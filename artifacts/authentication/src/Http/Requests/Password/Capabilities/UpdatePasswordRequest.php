<?php

namespace Ugarit\Artifacts\Authentication\Http\Requests\Password\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authentication\Capabilities\Password\SavePasswordCapability;

/**
 * Validates payload for UpdatePasswordRequest.
 */
#[ForAction(SavePasswordCapability::class)]
class UpdatePasswordRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'required|integer|exists:users,id',
            'hash' => 'required|string|max:255',
            'algorithm' => 'required|string|max:255',
            'is_current' => 'required|boolean',
            'status' => 'required|string|max:255',
            'failed_attempts' => 'required|integer',
            'locked_until' => 'nullable|date',
            'expires_at' => 'nullable|date',
            'password_changed_at' => 'nullable|date',
        ];
    }
}

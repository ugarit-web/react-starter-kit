<?php

namespace Ugarit\Artifacts\Authentication\Http\Requests\Credential\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authentication\Capabilities\Credential\SaveCredentialCapability;

/**
 * Validates payload for UpdateCredentialRequest.
 */
#[ForAction(SaveCredentialCapability::class)]
class UpdateCredentialRequest extends FormRequest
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
            'credential_type_id' => 'required|integer|exists:types,id',
            'identifier' => 'required|string|max:255',
            'secret' => 'nullable|string|max:255',
            'is_active' => 'required|boolean',
            'expires_at' => 'nullable|date',
            'last_used_at' => 'nullable|date',
        ];
    }
}

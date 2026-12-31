<?php

namespace Ugarit\Artifacts\Authentication\Http\Requests\PersonalAccessToken\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authentication\Capabilities\PersonalAccessToken\SavePersonalAccessTokenCapability;

/**
 * Validates payload for UpdatePersonalAccessTokenRequest.
 */
#[ForAction(SavePersonalAccessTokenCapability::class)]
class UpdatePersonalAccessTokenRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'tokenable_type' => 'required|string|max:255',
            'tokenable_id' => 'required|integer',
            'name' => 'required|string|max:255',
            'token' => 'required|string|max:255',
            'abilities' => 'nullable|string|max:255',
            'last_used_at' => 'nullable|date',
            'expires_at' => 'nullable|date',
        ];
    }
}

<?php

namespace Ugarit\Artifacts\Authentication\Http\Requests\LoginAudit\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authentication\Capabilities\LoginAudit\SaveLoginAuditCapability;

/**
 * Validates payload for UpdateLoginAuditRequest.
 */
#[ForAction(SaveLoginAuditCapability::class)]
class UpdateLoginAuditRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'user_id' => 'nullable|integer|exists:users,id',
            'identifier' => 'required|string|max:255',
            'ip_address' => 'nullable|string|max:255',
            'user_agent' => 'nullable|string|max:255',
            'status' => 'required|string|max:255',
            'failure_reason' => 'nullable|string|max:255',
        ];
    }
}

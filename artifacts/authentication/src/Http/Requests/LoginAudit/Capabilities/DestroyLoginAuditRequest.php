<?php

namespace Ugarit\Artifacts\Authentication\Http\Requests\LoginAudit\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Authentication\Capabilities\LoginAudit\DestroyLoginAuditCapability;
use Ugarit\Artifacts\Authentication\Models\LoginAudit;

/**
 * Validates the deletion of a login audit, confirmed by typing its identifier.
 */
#[ForAction(DestroyLoginAuditCapability::class)]
class DestroyLoginAuditRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * identifier of the login audit being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $loginAudit = $this->route('login_audit');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($loginAudit instanceof LoginAudit ? [(string) $loginAudit->identifier] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

<?php

namespace Ugarit\Artifacts\Authentication\Http\Requests\Credential\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Authentication\Capabilities\Credential\DestroyCredentialCapability;
use Ugarit\Artifacts\Authentication\Models\Credential;

/**
 * Validates the deletion of a credential, confirmed by typing its identifier.
 */
#[ForAction(DestroyCredentialCapability::class)]
class DestroyCredentialRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * identifier of the credential being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $credential = $this->route('credential');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($credential instanceof Credential ? [(string) $credential->identifier] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

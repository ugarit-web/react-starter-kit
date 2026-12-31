<?php

namespace Ugarit\Artifacts\Authentication\Http\Requests\Password\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Authentication\Capabilities\Password\DestroyPasswordCapability;
use Ugarit\Artifacts\Authentication\Models\Password;

/**
 * Validates the deletion of a password, confirmed by typing its hash.
 */
#[ForAction(DestroyPasswordCapability::class)]
class DestroyPasswordRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * hash of the password being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $password = $this->route('password');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($password instanceof Password ? [(string) $password->hash] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

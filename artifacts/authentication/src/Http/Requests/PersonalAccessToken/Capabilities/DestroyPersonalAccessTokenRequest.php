<?php

namespace Ugarit\Artifacts\Authentication\Http\Requests\PersonalAccessToken\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Authentication\Capabilities\PersonalAccessToken\DestroyPersonalAccessTokenCapability;
use Ugarit\Artifacts\Authentication\Models\PersonalAccessToken;

/**
 * Validates the deletion of a personal access token, confirmed by typing its name.
 */
#[ForAction(DestroyPersonalAccessTokenCapability::class)]
class DestroyPersonalAccessTokenRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * name of the personal access token being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $personalAccessToken = $this->route('personal_access_token');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($personalAccessToken instanceof PersonalAccessToken ? [(string) $personalAccessToken->name] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

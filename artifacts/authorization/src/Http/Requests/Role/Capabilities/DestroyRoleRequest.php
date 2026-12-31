<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\Role\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Authorization\Capabilities\Role\DestroyRoleCapability;
use Ugarit\Artifacts\Authorization\Models\Role;

/**
 * Validates the deletion of a role, confirmed by typing its slug.
 */
#[ForAction(DestroyRoleCapability::class)]
class DestroyRoleRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * slug of the role being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $role = $this->route('role');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($role instanceof Role ? [(string) $role->slug] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

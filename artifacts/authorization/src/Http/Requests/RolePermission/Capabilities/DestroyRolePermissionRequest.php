<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\RolePermission\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Authorization\Capabilities\RolePermission\DestroyRolePermissionCapability;
use Ugarit\Artifacts\Authorization\Models\RolePermission;

/**
 * Validates the deletion of a role permission, confirmed by typing its id.
 */
#[ForAction(DestroyRolePermissionCapability::class)]
class DestroyRolePermissionRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * id of the role permission being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rolePermission = $this->route('role_permission');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($rolePermission instanceof RolePermission ? [(string) $rolePermission->id] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

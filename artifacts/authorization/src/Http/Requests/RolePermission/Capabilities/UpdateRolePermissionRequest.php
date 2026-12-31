<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\RolePermission\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authorization\Capabilities\RolePermission\SaveRolePermissionCapability;

/**
 * Validates payload for UpdateRolePermissionRequest.
 */
#[ForAction(SaveRolePermissionCapability::class)]
class UpdateRolePermissionRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'role_id' => 'required|integer|exists:roles,id',
            'permission_id' => 'required|integer|exists:permissions,id',
        ];
    }
}

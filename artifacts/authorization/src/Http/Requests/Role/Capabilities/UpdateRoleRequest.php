<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\Role\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authorization\Capabilities\Role\SaveRoleCapability;

/**
 * Validates payload for UpdateRoleRequest.
 */
#[ForAction(SaveRoleCapability::class)]
class UpdateRoleRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
            'scope' => 'required|string|max:255',
            'is_system' => 'required|boolean',
        ];
    }
}

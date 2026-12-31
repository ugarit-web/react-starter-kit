<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\Permission\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\DestroyPermissionCapability;
use Ugarit\Artifacts\Authorization\Models\Permission;

/**
 * Validates the deletion of a permission, confirmed by typing its name.
 */
#[ForAction(DestroyPermissionCapability::class)]
class DestroyPermissionRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * name of the permission being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $permission = $this->route('permission');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($permission instanceof Permission ? [(string) $permission->name] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

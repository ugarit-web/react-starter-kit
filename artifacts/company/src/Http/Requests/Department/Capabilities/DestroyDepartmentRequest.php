<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Department\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Company\Capabilities\Department\DestroyDepartmentCapability;
use Ugarit\Artifacts\Company\Models\Department;

/**
 * Validates the deletion of a department, confirmed by typing its slug.
 */
#[ForAction(DestroyDepartmentCapability::class)]
class DestroyDepartmentRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * slug of the department being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $department = $this->route('department');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($department instanceof Department ? [(string) $department->slug] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

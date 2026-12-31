<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Department\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Company\Capabilities\Department\SaveDepartmentCapability;

/**
 * Validates input for updating a Department; it may move to another existing branch.
 */
#[ForAction(SaveDepartmentCapability::class)]
class UpdateDepartmentRequest extends FormRequest
{
    /**
     * Validation rules of the update payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $departmentId = $this->route('department')?->id ?? $this->route('department');

        return [
            'branch_id' => ['required', 'integer', Rule::exists('branches', 'id')->whereNull('deleted_at')],
            'slug' => 'required|string|min:2|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/|unique:departments,slug,'.$departmentId,
            'name' => 'required|string|max:255',
            'active' => 'required|boolean',
        ];
    }
}

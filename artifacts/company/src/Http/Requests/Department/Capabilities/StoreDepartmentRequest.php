<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Department\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Company\Capabilities\Department\SaveDepartmentCapability;

/**
 * Validates input for creating a Department under an existing branch.
 */
#[ForAction(SaveDepartmentCapability::class)]
class StoreDepartmentRequest extends FormRequest
{
    /**
     * Validation rules of the creation payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'branch_id' => ['required', 'integer', Rule::exists('branches', 'id')->whereNull('deleted_at')],
            'slug' => 'required|string|min:2|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/|unique:departments,slug',
            'name' => 'required|string|max:255',
            'active' => 'required|boolean',
        ];
    }
}

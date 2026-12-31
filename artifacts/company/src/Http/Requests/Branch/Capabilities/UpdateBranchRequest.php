<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Branch\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Company\Capabilities\Branch\SaveBranchCapability;

/**
 * Validates input for updating a Branch (Capability layer).
 */
#[ForAction(SaveBranchCapability::class)]
class UpdateBranchRequest extends FormRequest
{
    public function rules(): array
    {
        $branchId = $this->route('branch')?->id ?? $this->route('branch');

        return [
            'slug'   => 'required|string|min:2|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/|unique:branches,slug,' . $branchId,
            'active' => 'required|boolean',
        ];
    }
}

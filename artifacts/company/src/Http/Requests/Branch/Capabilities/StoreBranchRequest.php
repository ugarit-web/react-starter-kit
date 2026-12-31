<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Branch\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Company\Capabilities\Branch\SaveBranchCapability;

/**
 * Validates input for creating a Branch (Capability layer).
 */
#[ForAction(SaveBranchCapability::class)]
class StoreBranchRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'slug'   => 'required|string|min:2|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/|unique:branches,slug',
            'active' => 'required|boolean',
        ];
    }
}

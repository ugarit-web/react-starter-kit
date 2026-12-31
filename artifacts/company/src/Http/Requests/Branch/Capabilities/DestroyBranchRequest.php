<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Branch\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Company\Capabilities\Branch\DestroyBranchCapability;

/**
 * Validates input for deleting a Branch (Capability layer).
 */
#[ForAction(DestroyBranchCapability::class)]
class DestroyBranchRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'slug_confirmation' => 'required|string|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/|exists:branches,slug',
            'force'             => 'required|boolean',
        ];
    }
}

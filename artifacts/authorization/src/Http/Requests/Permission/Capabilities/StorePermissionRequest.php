<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\Permission\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\SavePermissionCapability;

/**
 * Validates payload for StorePermissionRequest.
 */
#[ForAction(SavePermissionCapability::class)]
class StorePermissionRequest extends FormRequest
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
            'artifact' => 'required|string|max:255',
            'resource' => 'required|string|max:255',
            'action' => 'required|string|max:255',
        ];
    }
}

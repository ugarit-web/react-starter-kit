<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\Permission\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authorization\Features\Permission\SavePermissionFeature;

/**
 * Validates payload for UpdatePermissionRequest.
 */
#[ForAction(SavePermissionFeature::class)]
class UpdatePermissionRequest extends FormRequest
{
    /**
     * Translatable attribute names to normalize and expand.
     *
     * @var array<int, string>
     */
    protected array $translatable = ['display_name', 'description'];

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
            'display_name' => 'required|string',
            'description' => 'nullable|string',
        ];
    }
}

<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\Role\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authorization\Features\Role\SaveRoleFeature;

/**
 * Validates payload for UpdateRoleRequest.
 */
#[ForAction(SaveRoleFeature::class)]
class UpdateRoleRequest extends FormRequest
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
            'slug' => 'required|string|max:255',
            'scope' => 'required|string|max:255',
            'is_system' => 'required|boolean',
            'display_name' => 'required|string',
            'description' => 'nullable|string',
        ];
    }
}

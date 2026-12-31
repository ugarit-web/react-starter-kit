<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\Role\Capabilities\Translation;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authorization\Capabilities\Role\Translation\SaveRoleTranslationCapability;

/**
 * Validates the update of one Role translation; its locale does not change.
 */
#[ForAction(SaveRoleTranslationCapability::class)]
class UpdateRoleTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'display_name' => 'required|string',
            'description' => 'nullable|string',
        ];
    }
}

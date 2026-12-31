<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\Permission\Capabilities\Translation;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\Translation\SavePermissionTranslationCapability;

/**
 * Validates the update of one Permission translation; its locale does not change.
 */
#[ForAction(SavePermissionTranslationCapability::class)]
class UpdatePermissionTranslationRequest extends FormRequest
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

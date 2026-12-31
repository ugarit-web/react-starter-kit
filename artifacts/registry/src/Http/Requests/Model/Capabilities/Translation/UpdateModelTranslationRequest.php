<?php

namespace Ugarit\Artifacts\Registry\Http\Requests\Model\Capabilities\Translation;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Registry\Capabilities\Model\Translation\SaveModelTranslationCapability;

/**
 * Validates the update of one Model translation; its locale does not change.
 */
#[ForAction(SaveModelTranslationCapability::class)]
class UpdateModelTranslationRequest extends FormRequest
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

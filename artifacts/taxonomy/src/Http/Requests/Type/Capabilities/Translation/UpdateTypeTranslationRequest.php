<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Type\Capabilities\Translation;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\Translation\SaveTypeTranslationCapability;

/**
 * Validates the update of one Type translation; its locale does not change.
 */
#[ForAction(SaveTypeTranslationCapability::class)]
class UpdateTypeTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:64',
            'description' => 'nullable|string',
        ];
    }
}

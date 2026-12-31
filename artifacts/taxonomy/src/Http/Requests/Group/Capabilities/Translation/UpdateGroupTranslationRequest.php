<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Group\Capabilities\Translation;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\Translation\SaveGroupTranslationCapability;

/**
 * Validates the update of one Group translation; its locale does not change.
 */
#[ForAction(SaveGroupTranslationCapability::class)]
class UpdateGroupTranslationRequest extends FormRequest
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
        ];
    }
}

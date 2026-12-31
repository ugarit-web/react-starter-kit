<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Group\Capabilities\Translation;

use Heritage\Database\Eloquent\ModelTranslation;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\Translation\DestroyGroupTranslationCapability;

/**
 * Validates the deletion of one Group translation, confirmed by typing its name.
 */
#[ForAction(DestroyGroupTranslationCapability::class)]
class DestroyGroupTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $translation = $this->route('group_translation');

        return [
            'name_confirmation' => [
                'required',
                'string',
                Rule::in($translation instanceof ModelTranslation ? [(string) $translation->name] : []),
            ],
        ];
    }
}

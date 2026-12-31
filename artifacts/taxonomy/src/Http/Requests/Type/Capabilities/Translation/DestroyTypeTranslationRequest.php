<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Type\Capabilities\Translation;

use Heritage\Database\Eloquent\ModelTranslation;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\Translation\DestroyTypeTranslationCapability;

/**
 * Validates the deletion of one Type translation, confirmed by typing its name.
 */
#[ForAction(DestroyTypeTranslationCapability::class)]
class DestroyTypeTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $translation = $this->route('type_translation');

        return [
            'name_confirmation' => [
                'required',
                'string',
                Rule::in($translation instanceof ModelTranslation ? [(string) $translation->name] : []),
            ],
        ];
    }
}

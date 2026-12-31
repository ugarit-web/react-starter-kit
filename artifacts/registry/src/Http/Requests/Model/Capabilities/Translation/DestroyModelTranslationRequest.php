<?php

namespace Ugarit\Artifacts\Registry\Http\Requests\Model\Capabilities\Translation;

use Heritage\Database\Eloquent\ModelTranslation;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Registry\Capabilities\Model\Translation\DestroyModelTranslationCapability;

/**
 * Validates the deletion of one Model translation, confirmed by typing its display name.
 */
#[ForAction(DestroyModelTranslationCapability::class)]
class DestroyModelTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $translation = $this->route('model_translation');

        return [
            'display_name_confirmation' => [
                'required',
                'string',
                Rule::in($translation instanceof ModelTranslation ? [(string) $translation->display_name] : []),
            ],
        ];
    }
}

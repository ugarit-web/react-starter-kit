<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\Role\Capabilities\Translation;

use Heritage\Database\Eloquent\ModelTranslation;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Authorization\Capabilities\Role\Translation\DestroyRoleTranslationCapability;

/**
 * Validates the deletion of one Role translation, confirmed by typing its display name.
 */
#[ForAction(DestroyRoleTranslationCapability::class)]
class DestroyRoleTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $translation = $this->route('role_translation');

        return [
            'display_name_confirmation' => [
                'required',
                'string',
                Rule::in($translation instanceof ModelTranslation ? [(string) $translation->display_name] : []),
            ],
        ];
    }
}

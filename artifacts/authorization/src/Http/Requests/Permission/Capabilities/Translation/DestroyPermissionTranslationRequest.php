<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\Permission\Capabilities\Translation;

use Heritage\Database\Eloquent\ModelTranslation;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\Translation\DestroyPermissionTranslationCapability;

/**
 * Validates the deletion of one Permission translation, confirmed by typing its display name.
 */
#[ForAction(DestroyPermissionTranslationCapability::class)]
class DestroyPermissionTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $translation = $this->route('permission_translation');

        return [
            'display_name_confirmation' => [
                'required',
                'string',
                Rule::in($translation instanceof ModelTranslation ? [(string) $translation->display_name] : []),
            ],
        ];
    }
}

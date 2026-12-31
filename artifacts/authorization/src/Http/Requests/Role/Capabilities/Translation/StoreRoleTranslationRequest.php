<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\Role\Capabilities\Translation;

use Closure;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Translation\Locales;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Authorization\Capabilities\Role\Translation\SaveRoleTranslationCapability;
use Ugarit\Artifacts\Authorization\Models\Role;

/**
 * Validates the translation of a Role for one locale, which it must not have yet.
 */
#[ForAction(SaveRoleTranslationCapability::class)]
class StoreRoleTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $role = $this->route('role');

        return [
            'locale' => [
                'required',
                'string',
                Rule::in(Locales::resolver()->available()),
                function (string $attribute, mixed $value, Closure $fail) use ($role) {
                    if ($role instanceof Role && $role->hasTranslation((string) $value)) {
                        $fail('validation.unique')->translate();
                    }
                },
            ],
            'display_name' => 'required|string',
            'description' => 'nullable|string',
        ];
    }
}

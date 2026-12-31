<?php

namespace Ugarit\Artifacts\Authorization\Http\Requests\Permission\Capabilities\Translation;

use Closure;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Translation\Locales;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Authorization\Capabilities\Permission\Translation\SavePermissionTranslationCapability;
use Ugarit\Artifacts\Authorization\Models\Permission;

/**
 * Validates the translation of a Permission for one locale, which it must not have yet.
 */
#[ForAction(SavePermissionTranslationCapability::class)]
class StorePermissionTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $permission = $this->route('permission');

        return [
            'locale' => [
                'required',
                'string',
                Rule::in(Locales::resolver()->available()),
                function (string $attribute, mixed $value, Closure $fail) use ($permission) {
                    if ($permission instanceof Permission && $permission->hasTranslation((string) $value)) {
                        $fail('validation.unique')->translate();
                    }
                },
            ],
            'display_name' => 'required|string',
            'description' => 'nullable|string',
        ];
    }
}

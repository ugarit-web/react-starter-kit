<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Type\Capabilities\Translation;

use Closure;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Translation\Locales;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\Translation\SaveTypeTranslationCapability;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Validates the translation of a Type for one locale, which it must not have yet.
 */
#[ForAction(SaveTypeTranslationCapability::class)]
class StoreTypeTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $type = $this->route('type');

        return [
            'locale' => [
                'required',
                'string',
                Rule::in(Locales::resolver()->available()),
                function (string $attribute, mixed $value, Closure $fail) use ($type) {
                    if ($type instanceof Type && $type->hasTranslation((string) $value)) {
                        $fail('validation.unique')->translate();
                    }
                },
            ],
            'name' => 'required|string|min:2|max:64',
            'description' => 'nullable|string',
        ];
    }
}

<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Group\Capabilities\Translation;

use Closure;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Translation\Locales;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\Translation\SaveGroupTranslationCapability;
use Ugarit\Artifacts\Taxonomy\Models\Group;

/**
 * Validates the translation of a Group for one locale, which it must not have yet.
 */
#[ForAction(SaveGroupTranslationCapability::class)]
class StoreGroupTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $group = $this->route('group');

        return [
            'locale' => [
                'required',
                'string',
                Rule::in(Locales::resolver()->available()),
                function (string $attribute, mixed $value, Closure $fail) use ($group) {
                    if ($group instanceof Group && $group->hasTranslation((string) $value)) {
                        $fail('validation.unique')->translate();
                    }
                },
            ],
            'name' => 'required|string|min:2|max:64',
        ];
    }
}

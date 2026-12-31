<?php

namespace Ugarit\Artifacts\Registry\Http\Requests\Model\Capabilities\Translation;

use Closure;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Translation\Locales;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Registry\Capabilities\Model\Translation\SaveModelTranslationCapability;
use Ugarit\Artifacts\Registry\Models\Model;

/**
 * Validates the translation of a Model for one locale, which it must not have yet.
 */
#[ForAction(SaveModelTranslationCapability::class)]
class StoreModelTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $model = $this->route('model');

        return [
            'locale' => [
                'required',
                'string',
                Rule::in(Locales::resolver()->available()),
                function (string $attribute, mixed $value, Closure $fail) use ($model) {
                    if ($model instanceof Model && $model->hasTranslation((string) $value)) {
                        $fail('validation.unique')->translate();
                    }
                },
            ],
            'display_name' => 'required|string',
            'description' => 'nullable|string',
        ];
    }
}

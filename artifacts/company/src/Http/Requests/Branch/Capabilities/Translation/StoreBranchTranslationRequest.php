<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Branch\Capabilities\Translation;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Translation\Locales;
use Heritage\Validation\Rule;
use Heritage\Validation\Rules\UniqueTranslation;
use Ugarit\Artifacts\Company\Capabilities\Branch\Translation\SaveBranchTranslationCapability;
use Ugarit\Artifacts\Company\Models\Branch;

/**
 * Validates input for creating the translation of a Branch for one locale (Capability layer).
 *
 * A single translation row: "locale" is a locale code and "name" a plain field.
 */
#[ForAction(SaveBranchTranslationCapability::class)]
class StoreBranchTranslationRequest extends FormRequest
{
    public function rules(): array
    {
        $branch = $this->route('branch');

        return [
            'locale' => [
                'required',
                'string',
                Rule::in(Locales::resolver()->available()),
                function (string $attribute, mixed $value, \Closure $fail) use ($branch) {
                    if ($branch instanceof Branch && $branch->hasTranslation((string) $value)) {
                        $fail('validation.unique')->translate();
                    }
                },
            ],
            'name' => [
                'required',
                'string',
                'min:2',
                'max:64',
                new UniqueTranslation(Branch::class, locale: (string) $this->input('locale')),
            ],
        ];
    }
}

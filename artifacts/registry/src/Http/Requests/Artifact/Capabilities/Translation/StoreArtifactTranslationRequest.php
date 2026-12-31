<?php

namespace Ugarit\Artifacts\Registry\Http\Requests\Artifact\Capabilities\Translation;

use Closure;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Translation\Locales;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\Translation\SaveArtifactTranslationCapability;
use Ugarit\Artifacts\Registry\Models\Artifact;

/**
 * Validates the translation of a Artifact for one locale, which it must not have yet.
 */
#[ForAction(SaveArtifactTranslationCapability::class)]
class StoreArtifactTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $artifact = $this->route('artifact');

        return [
            'locale' => [
                'required',
                'string',
                Rule::in(Locales::resolver()->available()),
                function (string $attribute, mixed $value, Closure $fail) use ($artifact) {
                    if ($artifact instanceof Artifact && $artifact->hasTranslation((string) $value)) {
                        $fail('validation.unique')->translate();
                    }
                },
            ],
            'name' => 'required|string|min:2|max:64',
            'description' => 'nullable|string',
        ];
    }
}

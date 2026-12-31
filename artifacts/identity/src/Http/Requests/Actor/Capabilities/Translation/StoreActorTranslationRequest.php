<?php

namespace Ugarit\Artifacts\Identity\Http\Requests\Actor\Capabilities\Translation;

use Closure;
use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Translation\Locales;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Identity\Capabilities\Actor\Translation\SaveActorTranslationCapability;
use Ugarit\Artifacts\Identity\Models\Actor;

/**
 * Validates the translation of a Actor for one locale, which it must not have yet.
 */
#[ForAction(SaveActorTranslationCapability::class)]
class StoreActorTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $actor = $this->route('actor');

        return [
            'locale' => [
                'required',
                'string',
                Rule::in(Locales::resolver()->available()),
                function (string $attribute, mixed $value, Closure $fail) use ($actor) {
                    if ($actor instanceof Actor && $actor->hasTranslation((string) $value)) {
                        $fail('validation.unique')->translate();
                    }
                },
            ],
            'display_name' => 'required|string',
            'bio' => 'required|string',
        ];
    }
}

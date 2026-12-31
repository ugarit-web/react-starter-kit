<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Statistic\UseCases\Translation;

use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;

/**
 * Validates input for updating a Statistic translation (use case layer).
 *
 * Ensures the updated translation payload is normalized before
 * being mapped into a SaveStatisticTranslationDTO.
 */
class UpdateStatisticTranslationRequest extends FormRequest
{
    /**
     * Determine whether the request is authorized.
     *
     * Authorization is handled elsewhere (e.g., policies/middleware),
     * so this request always allows execution.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules applied to the incoming update payload.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            // Updated localized name (ignore current translation record).
            'name' => 'required|string|min:2|unique:statistic_translations,name,' .
                $this->route('statistic_translation')->id,
        ];
    }
}

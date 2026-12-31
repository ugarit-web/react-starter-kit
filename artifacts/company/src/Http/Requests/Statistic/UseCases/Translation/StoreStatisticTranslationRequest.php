<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Statistic\UseCases\Translation;

use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;

/**
 * Validates input for creating a Statistic translation (use case layer).
 *
 * Ensures the translation payload is safe and normalized before
 * being mapped into a SaveStatisticTranslationDTO.
 */
class StoreStatisticTranslationRequest extends FormRequest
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
     * Validation rules applied to the incoming translation payload.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            // Target locale for the translation.
            'locale_id' => 'required|int|exists:locales,id',

            // Localized statistic name (globally unique).
            'name' => 'required|string|min:2|unique:statistic_translations,name',
        ];
    }
}

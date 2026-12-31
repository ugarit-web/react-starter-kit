<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Sector\UseCases\Translation;

use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;

/**
 * Validates input for creating a Sector translation (use case layer).
 *
 * Ensures the translation payload is safe and normalized before
 * being mapped into a SaveSectorTranslationDTO.
 */
class StoreSectorTranslationRequest extends FormRequest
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

            // Localized sector name (globally unique).
            'name' => 'required|string|min:2|unique:sector_translations,name',
        ];
    }
}

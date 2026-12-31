<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Statistic\UseCases\Translation;

use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;

/**
 * Validates input for deleting a Statistic translation (use case layer).
 *
 * Requires an explicit confirmation value to reduce accidental deletions.
 */
class DestroyStatisticTranslationRequest extends FormRequest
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
     * Validation rules applied to the deletion payload.
     *
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            // Confirmation value used to validate the destructive action.
            'name_confirmation' => 'required|string|exists:statistic_translations,name',
        ];
    }
}

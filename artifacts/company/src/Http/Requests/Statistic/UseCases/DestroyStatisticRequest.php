<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Statistic\UseCases;

use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;

/**
 * Validates input for deleting a Statistic (use case layer).
 *
 * Requires explicit confirmation data and deletion flags
 * before the request can be mapped into a DestroyStatisticDTO.
 */
class DestroyStatisticRequest extends FormRequest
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
            // Slug confirmation to prevent accidental deletion.
            'slug_confirmation' => 'required|string|regex:/^[a-z]+(?:-[a-z]+)*$/|exists:statistics,slug',

            // Indicates whether the record should be permanently deleted.
            'force' => 'required|boolean:true,false,1,0,on,off,yes,no,y,n',
        ];
    }
}

<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Statistic\UseCases;

use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;

/**
 * Validates input for updating a Statistic (use case layer).
 *
 * Ensures the payload is normalized and safe before being mapped
 * into a SaveStatisticDTO for update execution.
 */
class UpdateStatisticRequest extends FormRequest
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
             // Statistic number.
            'no' => 'required|integer|min:1',

            // URL-friendly unique identifier (ignore current statistic).
            'slug' => 'required|string|min:2|regex:/^[a-z]+(?:-[a-z]+)*$/|unique:statistics,slug,' .
                $this->route('statistic')->id,

            // Boolean flag controlling visibility/activation state.
            'active' => 'required|boolean:true,false,1,0,on,off,yes,no,y,n',
        ];
    }
}

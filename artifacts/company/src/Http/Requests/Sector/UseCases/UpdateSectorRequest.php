<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Sector\UseCases;

use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;

/**
 * Validates input for updating a Sector (use case layer).
 *
 * Ensures the payload is normalized and safe before being mapped
 * into a SaveSectorDTO for update execution.
 */
class UpdateSectorRequest extends FormRequest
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
            // URL-friendly unique identifier (ignore current sector).
            'slug' => 'required|string|min:2|regex:/^[a-z]+(?:-[a-z]+)*$/|unique:sectors,slug,' .
                $this->route('sector')->id,

            // Boolean flag controlling visibility/activation state.
            'active' => 'required|boolean:true,false,1,0,on,off,yes,no,y,n',
        ];
    }
}

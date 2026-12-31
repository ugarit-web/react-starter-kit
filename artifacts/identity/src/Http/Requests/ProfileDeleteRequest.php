<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Identity\Http\Requests;

use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;

/**
 * Class ProfileDeleteRequest
 *
 * Form request handling user account deletion.
 */
class ProfileDeleteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, ValidationRule|array<mixed>|string>>
     */
    public function rules(): array
    {
        return [
            'password' => ['required', 'string', 'current_password'],
        ];
    }
}

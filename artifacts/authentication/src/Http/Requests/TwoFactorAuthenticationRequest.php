<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Http\Requests;

use Heritage\Foundation\Http\FormRequest;

/**
 * Class TwoFactorAuthenticationRequest
 *
 * Native FormRequest for the two-factor authentication challenge flow
 * owned by the Authentication artifact without Fortify dependency.
 */
class TwoFactorAuthenticationRequest extends FormRequest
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
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [];
    }
}

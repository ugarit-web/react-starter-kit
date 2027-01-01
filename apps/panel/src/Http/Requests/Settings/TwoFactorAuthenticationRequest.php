<?php

declare(strict_types=1);

namespace Apps\Panel\Http\Requests\Settings;

use Heritage\Contracts\Validation\ValidationRule;
use Heritage\Foundation\Http\FormRequest;

/**
 * Class TwoFactorAuthenticationRequest
 *
 * Native FormRequest guarding security settings access without Fortify.
 */
class TwoFactorAuthenticationRequest extends FormRequest
{
    /**
     * Authorize the authenticated user to view security settings.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [];
    }
}

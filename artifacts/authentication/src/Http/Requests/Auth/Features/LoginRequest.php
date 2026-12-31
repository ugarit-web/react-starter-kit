<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Http\Requests\Auth\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authentication\Features\Auth\LoginFeature;

/**
 * Class LoginRequest
 *
 * FormRequest responsible for validating incoming HTTP payloads for user credential authentication.
 * Enforces presence of account identifier (username or contact email/phone) and password.
 */
#[ForAction(LoginFeature::class)]
class LoginRequest extends FormRequest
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
     * Validation rules applied to the incoming authentication payload.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'email' => ['required_without:username', 'string'],
            'username' => ['required_without:email', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }
}

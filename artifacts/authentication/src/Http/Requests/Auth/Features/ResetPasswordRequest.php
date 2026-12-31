<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Http\Requests\Auth\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authentication\Features\Auth\ResetPasswordFeature;
use Ugarit\Artifacts\Identity\Concerns\PasswordValidationRules;

/**
 * Class ResetPasswordRequest
 *
 * FormRequest responsible for validating incoming password reset payloads: verifies token,
 * email channel, new password against governance rules, and confirmation match.
 */
#[ForAction(ResetPasswordFeature::class)]
class ResetPasswordRequest extends FormRequest
{
    use PasswordValidationRules;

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
     * Validation rules applied to the incoming password reset payload.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => $this->passwordRules(),
        ];
    }
}

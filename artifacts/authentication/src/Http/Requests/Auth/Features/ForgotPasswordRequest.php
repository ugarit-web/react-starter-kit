<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Http\Requests\Auth\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authentication\Features\Auth\ForgotPasswordFeature;

/**
 * Class ForgotPasswordRequest
 *
 * FormRequest responsible for validating incoming HTTP requests to issue a password reset link.
 * Ensures the target account identifier (email) is provided and properly formatted.
 */
#[ForAction(ForgotPasswordFeature::class)]
class ForgotPasswordRequest extends FormRequest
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
     * Validation rules applied to the incoming forgot password payload.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
        ];
    }
}

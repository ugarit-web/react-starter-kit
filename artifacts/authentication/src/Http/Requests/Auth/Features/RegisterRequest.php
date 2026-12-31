<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Http\Requests\Auth\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authentication\Features\Auth\RegisterFeature;
use Ugarit\Artifacts\Identity\Concerns\PasswordValidationRules;

/**
 * Class RegisterRequest
 *
 * FormRequest responsible for validating incoming HTTP payloads for entity user registration.
 * Declares validation constraints on display name, primary email contact, and password security.
 */
#[ForAction(RegisterFeature::class)]
class RegisterRequest extends FormRequest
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
     * Validation rules applied to the incoming registration payload.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:contacts,contact_value'],
            'password' => $this->passwordRules(),
        ];
    }
}

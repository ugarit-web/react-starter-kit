<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Http\Requests;

use Heritage\Foundation\Http\FormRequest;
use Ugarit\Fortify\InteractsWithTwoFactorState;

/**
 * Class TwoFactorAuthenticationRequest
 *
 * Form request for the two-factor authentication challenge flow.
 * Belongs to the Authentication artifact, which owns all authentication flows
 * including the 2FA challenge step. The 2FA secret itself is stored in the
 * Identity artifact (users table), but the challenge HTTP flow lives here.
 */
class TwoFactorAuthenticationRequest extends FormRequest
{
    use InteractsWithTwoFactorState;

    /**
     * Determine if the user is authorized to make this request.
     *
     * All users reaching this endpoint are expected to be in a pending
     * two-factor challenge state, so authorization is open.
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
     * Validation is handled downstream by the Fortify pipeline;
     * this request primarily provides the 2FA state inspection trait.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [];
    }
}

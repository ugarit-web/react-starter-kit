<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Authentication\Http\Requests\Auth\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Authentication\Features\Auth\ConfirmPasswordFeature;

/**
 * Class ConfirmPasswordRequest
 *
 * FormRequest responsible for validating password confirmation payloads at sensitive operational checkpoints.
 */
#[ForAction(ConfirmPasswordFeature::class)]
class ConfirmPasswordRequest extends FormRequest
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
     * Validation rules applied to the incoming confirmation payload.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'password' => ['required', 'string'],
        ];
    }
}

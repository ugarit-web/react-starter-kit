<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Classification\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Taxonomy\Capabilities\Classification\SaveClassificationCapability;

/**
 * Validates payload for UpdateClassificationRequest.
 */
#[ForAction(SaveClassificationCapability::class)]
class UpdateClassificationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'active' => 'required|boolean',
        ];
    }
}

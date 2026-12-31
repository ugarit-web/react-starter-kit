<?php

namespace Ugarit\Artifacts\Registry\Http\Requests\Model\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Registry\Capabilities\Model\SaveModelCapability;

/**
 * Validates payload for UpdateModelRequest.
 */
#[ForAction(SaveModelCapability::class)]
class UpdateModelRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'artifact_id' => 'required|integer|exists:artifacts,id',
            'name' => 'required|string|max:255',
            'class_path' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ];
    }
}

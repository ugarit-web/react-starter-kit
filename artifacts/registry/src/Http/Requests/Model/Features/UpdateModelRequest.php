<?php

namespace Ugarit\Artifacts\Registry\Http\Requests\Model\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Registry\Features\Model\SaveModelFeature;

/**
 * Validates payload for UpdateModelRequest.
 */
#[ForAction(SaveModelFeature::class)]
class UpdateModelRequest extends FormRequest
{
    /**
     * Translatable attribute names to normalize and expand.
     *
     * @var array<int, string>
     */
    protected array $translatable = ['display_name', 'description'];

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
            'display_name' => 'required|string',
            'description' => 'nullable|string',
        ];
    }
}

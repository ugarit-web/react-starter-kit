<?php

namespace Ugarit\Artifacts\Registry\Http\Requests\Artifact\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Registry\Features\Artifact\SaveArtifactFeature;

/**
 * Validates payload for UpdateArtifactRequest.
 */
#[ForAction(SaveArtifactFeature::class)]
class UpdateArtifactRequest extends FormRequest
{
    /**
     * Translatable attribute names to normalize and expand.
     *
     * @var array<int, string>
     */
    protected array $translatable = ['name', 'description'];

    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'slug' => 'required|string|max:255',
            'artifact_type' => 'required|string|max:255',
            'version' => 'required|string|max:255',
            'is_enabled' => 'required|boolean',
            'name' => 'required|string|min:2|max:64',
            'description' => 'nullable|string',
        ];
    }
}

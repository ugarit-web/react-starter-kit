<?php

namespace Ugarit\Artifacts\Registry\Http\Requests\Artifact\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\SaveArtifactCapability;

/**
 * Validates payload for UpdateArtifactRequest.
 */
#[ForAction(SaveArtifactCapability::class)]
class UpdateArtifactRequest extends FormRequest
{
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
        ];
    }
}

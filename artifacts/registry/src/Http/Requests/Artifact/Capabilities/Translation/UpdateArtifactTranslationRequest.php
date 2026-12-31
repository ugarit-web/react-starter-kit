<?php

namespace Ugarit\Artifacts\Registry\Http\Requests\Artifact\Capabilities\Translation;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\Translation\SaveArtifactTranslationCapability;

/**
 * Validates the update of one Artifact translation; its locale does not change.
 */
#[ForAction(SaveArtifactTranslationCapability::class)]
class UpdateArtifactTranslationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|min:2|max:64',
            'description' => 'nullable|string',
        ];
    }
}

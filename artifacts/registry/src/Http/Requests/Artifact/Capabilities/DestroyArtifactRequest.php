<?php

namespace Ugarit\Artifacts\Registry\Http\Requests\Artifact\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Registry\Capabilities\Artifact\DestroyArtifactCapability;
use Ugarit\Artifacts\Registry\Models\Artifact;

/**
 * Validates the deletion of a artifact, confirmed by typing its slug.
 */
#[ForAction(DestroyArtifactCapability::class)]
class DestroyArtifactRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * slug of the artifact being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $artifact = $this->route('artifact');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($artifact instanceof Artifact ? [(string) $artifact->slug] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

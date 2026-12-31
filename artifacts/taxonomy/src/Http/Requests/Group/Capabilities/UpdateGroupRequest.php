<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Group\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\SaveGroupCapability;

/**
 * Validates payload for UpdateGroupRequest.
 */
#[ForAction(SaveGroupCapability::class)]
class UpdateGroupRequest extends FormRequest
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
            'active' => 'required|boolean',
        ];
    }
}

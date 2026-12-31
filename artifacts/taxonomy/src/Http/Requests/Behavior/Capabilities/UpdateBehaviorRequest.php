<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Behavior\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Taxonomy\Capabilities\Behavior\SaveBehaviorCapability;

/**
 * Validates payload for UpdateBehaviorRequest.
 */
#[ForAction(SaveBehaviorCapability::class)]
class UpdateBehaviorRequest extends FormRequest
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

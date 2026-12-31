<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Type\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\SaveTypeCapability;

/**
 * Validates payload for UpdateTypeRequest.
 */
#[ForAction(SaveTypeCapability::class)]
class UpdateTypeRequest extends FormRequest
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

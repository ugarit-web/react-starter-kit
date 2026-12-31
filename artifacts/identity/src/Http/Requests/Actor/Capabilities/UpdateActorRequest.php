<?php

namespace Ugarit\Artifacts\Identity\Http\Requests\Actor\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Identity\Capabilities\Actor\SaveActorCapability;

/**
 * Validates payload for UpdateActorRequest.
 */
#[ForAction(SaveActorCapability::class)]
class UpdateActorRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'entity_id' => 'required|integer|exists:entities,id',
            'context_id' => 'nullable|integer',
            'actor_type_id' => 'required|integer|exists:types,id',
            'is_active' => 'required|boolean',
        ];
    }
}

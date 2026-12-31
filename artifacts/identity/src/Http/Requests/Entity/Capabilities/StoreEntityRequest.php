<?php

namespace Ugarit\Artifacts\Identity\Http\Requests\Entity\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Identity\Capabilities\Entity\SaveEntityCapability;

/**
 * Validates payload for StoreEntityRequest.
 */
#[ForAction(SaveEntityCapability::class)]
class StoreEntityRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'entity_type_id' => 'required|integer|exists:types,id',
            'status' => 'required|string|max:255',
        ];
    }
}

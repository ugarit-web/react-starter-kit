<?php

namespace Ugarit\Artifacts\Contacts\Http\Requests\Contact\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Contacts\Capabilities\Contact\SaveContactCapability;

/**
 * Validates payload for UpdateContactRequest.
 */
#[ForAction(SaveContactCapability::class)]
class UpdateContactRequest extends FormRequest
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
            'contact_type_id' => 'required|integer|exists:types,id',
            'contact_value' => 'required|string|max:255',
            'is_primary' => 'required|boolean',
            'is_verified' => 'required|boolean',
        ];
    }
}

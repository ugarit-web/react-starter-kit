<?php

namespace Ugarit\Artifacts\Contacts\Http\Requests\Contact\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Contacts\Capabilities\Contact\DestroyContactCapability;
use Ugarit\Artifacts\Contacts\Models\Contact;

/**
 * Validates the deletion of a contact, confirmed by typing its contact value.
 */
#[ForAction(DestroyContactCapability::class)]
class DestroyContactRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * contact value of the contact being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $contact = $this->route('contact');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($contact instanceof Contact ? [(string) $contact->contact_value] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

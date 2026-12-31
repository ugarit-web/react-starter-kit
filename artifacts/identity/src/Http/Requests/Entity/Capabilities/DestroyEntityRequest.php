<?php

namespace Ugarit\Artifacts\Identity\Http\Requests\Entity\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Identity\Capabilities\Entity\DestroyEntityCapability;
use Ugarit\Artifacts\Identity\Models\Entity;

/**
 * Validates the deletion of a entity, confirmed by typing its status.
 */
#[ForAction(DestroyEntityCapability::class)]
class DestroyEntityRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * status of the entity being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $entity = $this->route('entity');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($entity instanceof Entity ? [(string) $entity->status] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

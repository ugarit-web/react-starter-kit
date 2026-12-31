<?php

namespace Ugarit\Artifacts\Identity\Http\Requests\Actor\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Identity\Capabilities\Actor\DestroyActorCapability;
use Ugarit\Artifacts\Identity\Models\Actor;

/**
 * Validates the deletion of a actor, confirmed by typing its id.
 */
#[ForAction(DestroyActorCapability::class)]
class DestroyActorRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * id of the actor being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $actor = $this->route('actor');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($actor instanceof Actor ? [(string) $actor->id] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

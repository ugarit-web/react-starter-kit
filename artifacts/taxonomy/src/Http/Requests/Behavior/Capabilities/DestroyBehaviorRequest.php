<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Behavior\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Taxonomy\Capabilities\Behavior\DestroyBehaviorCapability;
use Ugarit\Artifacts\Taxonomy\Models\Behavior;

/**
 * Validates the deletion of a behavior, confirmed by typing its slug.
 */
#[ForAction(DestroyBehaviorCapability::class)]
class DestroyBehaviorRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * slug of the behavior being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $behavior = $this->route('behavior');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($behavior instanceof Behavior ? [(string) $behavior->slug] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

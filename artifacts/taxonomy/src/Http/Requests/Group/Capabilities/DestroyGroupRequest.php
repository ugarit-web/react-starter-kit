<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Group\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Taxonomy\Capabilities\Group\DestroyGroupCapability;
use Ugarit\Artifacts\Taxonomy\Models\Group;

/**
 * Validates the deletion of a group, confirmed by typing its slug.
 */
#[ForAction(DestroyGroupCapability::class)]
class DestroyGroupRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * slug of the group being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $group = $this->route('group');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($group instanceof Group ? [(string) $group->slug] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

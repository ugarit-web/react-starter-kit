<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Type\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Taxonomy\Capabilities\Type\DestroyTypeCapability;
use Ugarit\Artifacts\Taxonomy\Models\Type;

/**
 * Validates the deletion of a type, confirmed by typing its slug.
 */
#[ForAction(DestroyTypeCapability::class)]
class DestroyTypeRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * slug of the type being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $type = $this->route('type');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($type instanceof Type ? [(string) $type->slug] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

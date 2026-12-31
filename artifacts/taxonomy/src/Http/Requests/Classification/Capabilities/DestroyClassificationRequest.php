<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Classification\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Taxonomy\Capabilities\Classification\DestroyClassificationCapability;
use Ugarit\Artifacts\Taxonomy\Models\Classification;

/**
 * Validates the deletion of a classification, confirmed by typing its id.
 */
#[ForAction(DestroyClassificationCapability::class)]
class DestroyClassificationRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * id of the classification being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $classification = $this->route('classification');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($classification instanceof Classification ? [(string) $classification->id] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

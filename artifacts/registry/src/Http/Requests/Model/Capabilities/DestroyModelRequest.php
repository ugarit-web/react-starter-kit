<?php

namespace Ugarit\Artifacts\Registry\Http\Requests\Model\Capabilities;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rule;
use Ugarit\Artifacts\Registry\Capabilities\Model\DestroyModelCapability;
use Ugarit\Artifacts\Registry\Models\Model;

/**
 * Validates the deletion of a model, confirmed by typing its name.
 */
#[ForAction(DestroyModelCapability::class)]
class DestroyModelRequest extends FormRequest
{
    /**
     * Validation rules applied to the incoming payload: the typed confirmation must be the
     * name of the model being deleted, and `force` deletes it permanently.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $model = $this->route('model');

        return [
            'confirmation' => [
                'required',
                'string',
                Rule::in($model instanceof Model ? [(string) $model->name] : []),
            ],
            'force' => 'sometimes|boolean',
        ];
    }
}

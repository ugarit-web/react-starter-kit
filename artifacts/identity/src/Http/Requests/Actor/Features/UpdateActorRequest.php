<?php

namespace Ugarit\Artifacts\Identity\Http\Requests\Actor\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Identity\Features\Actor\SaveActorFeature;

/**
 * Validates payload for UpdateActorRequest.
 */
#[ForAction(SaveActorFeature::class)]
class UpdateActorRequest extends FormRequest
{
    /**
     * Translatable attribute names to normalize and expand.
     *
     * @var array<int, string>
     */
    protected array $translatable = ['display_name', 'bio'];

    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'entity_id' => 'required|integer|exists:entities,id',
            'context_id' => 'nullable|integer',
            'actor_type_id' => 'required|integer|exists:types,id',
            'is_active' => 'required|boolean',
            'display_name' => 'required|string',
            'bio' => 'required|string',
        ];
    }
}

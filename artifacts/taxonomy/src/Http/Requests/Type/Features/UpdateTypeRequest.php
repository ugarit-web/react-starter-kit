<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Type\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Taxonomy\Features\Type\SaveTypeFeature;

/**
 * Validates payload for UpdateTypeRequest.
 */
#[ForAction(SaveTypeFeature::class)]
class UpdateTypeRequest extends FormRequest
{
    /**
     * Translatable attribute names to normalize and expand.
     *
     * @var array<int, string>
     */
    protected array $translatable = ['name', 'description'];

    /**
     * Validation rules applied to the incoming payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'slug' => 'required|string|max:255',
            'active' => 'required|boolean',
            'name' => 'required|string|min:2|max:64',
            'description' => 'nullable|string',
        ];
    }
}

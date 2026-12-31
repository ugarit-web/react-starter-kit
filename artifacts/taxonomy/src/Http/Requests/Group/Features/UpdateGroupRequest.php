<?php

namespace Ugarit\Artifacts\Taxonomy\Http\Requests\Group\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Ugarit\Artifacts\Taxonomy\Features\Group\SaveGroupFeature;

/**
 * Validates payload for UpdateGroupRequest.
 */
#[ForAction(SaveGroupFeature::class)]
class UpdateGroupRequest extends FormRequest
{
    /**
     * Translatable attribute names to normalize and expand.
     *
     * @var array<int, string>
     */
    protected array $translatable = ['name'];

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
        ];
    }
}

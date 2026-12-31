<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Branch\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rules\UniqueTranslation;
use Ugarit\Artifacts\Company\Features\Branch\SaveBranchFeature;
use Ugarit\Artifacts\Company\Models\Branch;

/**
 * Validates payload for creating a Branch entity through the Feature workflow layer.
 */
#[ForAction(SaveBranchFeature::class)]
class StoreBranchRequest extends FormRequest
{
    /**
     * Translatable attribute names to normalize and expand.
     *
     * @var array<int, string>
     */
    protected array $translatable = ['name'];

    /**
     * Validation rules applied to the incoming creation payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'slug'   => 'required|string|min:2|max:64|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/|unique:branches,slug',
            'name'   => ['required', 'string', 'min:2', 'max:64', new UniqueTranslation(Branch::class)],
            'active' => 'required|boolean',
        ];
    }
}

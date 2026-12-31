<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Branch\Features;

use Heritage\Foundation\Http\Attributes\ForAction;
use Heritage\Foundation\Http\FormRequest;
use Heritage\Validation\Rules\UniqueTranslation;
use Ugarit\Artifacts\Company\Features\Branch\SaveBranchFeature;
use Ugarit\Artifacts\Company\Models\Branch;

/**
 * Validates payload for updating an existing Branch entity through the Feature workflow layer.
 */
#[ForAction(SaveBranchFeature::class)]
class UpdateBranchRequest extends FormRequest
{
    /**
     * Translatable attribute names to normalize and expand.
     *
     * @var array<int, string>
     */
    protected array $translatable = ['name'];

    /**
     * Validation rules applied to the incoming update payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        $branchId = $this->route('branch')?->id ?? $this->route('branch');

        return [
            'slug'   => 'required|string|min:2|max:64|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/|unique:branches,slug,' . $branchId,
            'name'   => ['required', 'string', 'min:2', 'max:64', new UniqueTranslation(Branch::class, ignore: $branchId)],
            'active' => 'required|boolean',
        ];
    }
}

<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Statistic\Services;

use Heritage\Foundation\Http\FormRequest;

/**
 * Validates payload for updating an existing Statistic entity through the service layer.
 */
class UpdateStatisticRequest extends FormRequest
{
    /**
     * Translatable attribute names to normalize and expand.
     *
     * @var array<int, string>
     */
    protected array $translatable = ['name'];

    /**
     * Determine whether the request is authorized.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules applied to the incoming update payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        $statisticId = $this->route('statistic')?->id ?? $this->route('statistic');

        return [
            'no'     => 'required|integer|min:1',
            'slug'   => 'required|string|min:2|max:64|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/|unique:statistics,slug,' . $statisticId,
            'name'   => 'required|string|min:2|max:64',
            'active' => 'required|boolean',
        ];
    }
}

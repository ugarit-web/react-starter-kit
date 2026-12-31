<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Sector\Services;

use Heritage\Foundation\Http\FormRequest;

/**
 * Validates payload for creating a Sector entity through the service layer.
 */
class StoreSectorRequest extends FormRequest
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
     * Validation rules applied to the incoming creation payload.
     *
     * @return array<string, string>
     */
    public function rules(): array
    {
        return [
            'slug'   => 'required|string|min:2|max:64|regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/|unique:sectors,slug',
            'name'   => 'required|string|min:2|max:64',
            'active' => 'required|boolean',
        ];
    }
}

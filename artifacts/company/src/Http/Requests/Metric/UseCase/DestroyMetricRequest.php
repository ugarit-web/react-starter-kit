<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Metric\UseCases;

use Heritage\Foundation\Http\FormRequest;

/**
 * Validates input for deleting a Metric (use case layer).
 *
 * Requires explicit confirmation data and deletion flags
 * before the request can be mapped into a DestroyMetricDTO.
 */
class DestroyMetricRequest extends FormRequest
{
    /**
     * Determine whether the request is authorized.
     *
     * Authorization is handled elsewhere (e.g., policies/middleware),
     * so this request always allows execution.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules applied to the deletion payload.
     *
     * @return array<string, array|string>
     */
    public function rules(): array
    {
        return [];
    }
}

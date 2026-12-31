<?php

namespace Ugarit\Artifacts\Company\Http\Requests\Metric\Services;

use Heritage\Foundation\Http\FormRequest;

/**
 * Validates input for creating a Metric through the service layer.
 *
 * Ensures incoming HTTP data is normalized and safe before
 * being mapped into a SaveMetricDTO.
 */
class StoreMetricRequest extends FormRequest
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
     * Validation rules applied to the incoming request payload.
     *
     * @return array<string, array|string>
     */
    public function rules(): array
    {
        return [
            // ID of the owning polymorphic model (optional — independent relation).
            'metricable_id'   => 'nullable|integer|min:1',

            // Class of the owning polymorphic model (required when metricable_id is set).
            'metricable_type' => 'nullable|string|required_with:metricable_id',

            // ID of the owning Statistic.
            'statistic_id' => 'required|integer|exists:statistics,id',

            // Boolean flag controlling visibility/activation state.
            'active' => 'required|boolean:true,false,1,0,on,off,yes,no,y,n',
        ];
    }
}

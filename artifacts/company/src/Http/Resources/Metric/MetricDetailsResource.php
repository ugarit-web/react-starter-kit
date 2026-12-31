<?php

namespace Ugarit\Artifacts\Company\Http\Resources\Metric;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;

/**
 * JSON resource representing a detailed Metric view.
 *
 * Provides a stable API projection including optional
 * translation data when the relationship is eager-loaded.
 */
class MetricDetailsResource extends JsonResource
{
    /**
     * Disable the default "data" wrapper for this resource.
     *
     * @var string|null
     */
    public static $wrap = null;

    /**
     * Transform the resource into its API array representation.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'metricable_id'   => $this->metricable_id,
            'metricable_type' => $this->metricable_type,
            'statistic_id'    => $this->statistic_id,
            'active'          => $this->active,
            'created_at'      => $this->created_at,
            'updated_at'      => $this->updated_at,
        ];
    }
}

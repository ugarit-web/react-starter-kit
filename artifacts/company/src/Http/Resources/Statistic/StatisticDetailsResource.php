<?php

declare(strict_types=1);

namespace Ugarit\Artifacts\Company\Http\Resources\Statistic;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;

/**
 * JSON resource representing a detailed Statistic view.
 *
 * Provides a stable API projection including optional
 * translation data when the relationship is eager-loaded.
 */
class StatisticDetailsResource extends JsonResource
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
     * @param  Request  $request
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'no'            => $this->no,
            'slug'          => $this->slug,
            'name'          => $this->name,
            'active'        => $this->active,
            'created_at'    => $this->created_at,
            'updated_at'    => $this->updated_at,

            // Keyed by locale code, the same shape the forms submit (included when loaded):
            'translations'  => $this->whenLoaded('translations', fn () => (object) $this->translationsToArray()),
        ];
    }
}

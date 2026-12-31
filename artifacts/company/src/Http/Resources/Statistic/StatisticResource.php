<?php

namespace Ugarit\Artifacts\Company\Http\Resources\Statistic;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;

/**
 * JSON resource representing a lightweight Statistic view.
 *
 * Used for listings and general responses where only
 * core fields are required.
 */
class StatisticResource extends JsonResource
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
            'id'           => $this->id,
            'no'            => $this->no,
            'slug'         => $this->slug,
            'name'         => $this->name,
            'active'       => $this->active,
            'created_at'   => $this->created_at,
            'updated_at'   => $this->updated_at,
        ];
    }
}

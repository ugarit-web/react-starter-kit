<?php

namespace Ugarit\Artifacts\Company\Http\Resources\Branch;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;

/**
 * JSON resource representing a detailed Branch view.
 *
 * Provides a stable API projection including optional
 * translation data when the relationship is eager-loaded.
 */
class BranchDetailsResource extends JsonResource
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
            'id'            => $this->id,
            'slug'          => $this->slug,
            'name'          => $this->name,
            'active'        => $this->active,
            'created_at'    => $this->created_at,
            'updated_at'    => $this->updated_at,

            // Keyed by locale code, the same shape the forms submit (included when loaded):
            // {"ar": {"id": 5, "name": "...", "locale": "ar", "locale_id": 2, "created_at": ...}}
            'translations'  => $this->whenLoaded('translations', fn () => (object) $this->translationsToArray()),
        ];
    }
}

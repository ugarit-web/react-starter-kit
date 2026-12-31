<?php

namespace Ugarit\Artifacts\Company\Http\Resources\Department;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;
use Ugarit\Artifacts\Company\Http\Resources\Branch\BranchResource;

/**
 * JSON resource representing a Department with its branch (when loaded).
 */
class DepartmentResource extends JsonResource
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
            'id' => $this->id,
            'branch_id' => $this->branch_id,
            'slug' => $this->slug,
            'name' => $this->name,
            'active' => $this->active,
            'branch' => BranchResource::make($this->whenLoaded('branch')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

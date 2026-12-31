<?php

namespace Ugarit\Artifacts\Authorization\Http\Resources\ActorPermission;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;

/**
 * JSON resource representing a ActorPermission.
 */
class ActorPermissionResource extends JsonResource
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
            'actor_id' => $this->actor_id,
            'actor_label' => $this->whenLoaded('actor', fn () => $this->actor?->display_name),
            'permission_id' => $this->permission_id,
            'permission_label' => $this->whenLoaded('permission', fn () => $this->permission?->name ?? $this->permission?->slug),
            'context_id' => $this->context_id,
            'context_label' => $this->context_id ? \Ugarit\Artifacts\Identity\Support\EntityLabelResolver::resolve($this->relationLoaded('context') ? $this->context : null, $this->context_id) : null,
            'is_granted' => $this->is_granted,
            'expires_at' => $this->expires_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}

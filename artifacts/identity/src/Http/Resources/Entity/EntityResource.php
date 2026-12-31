<?php

namespace Ugarit\Artifacts\Identity\Http\Resources\Entity;

use Heritage\Http\Request;
use Heritage\Http\Resources\Json\JsonResource;

/**
 * JSON resource representing a Entity.
 */
class EntityResource extends JsonResource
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
        $displayName = $this->resolveDisplayName();

        return [
            'id' => $this->id,
            'entity_type_id' => $this->entity_type_id,
            'entity_type_label' => $this->whenLoaded('entityType', fn () => $this->entityType?->name ?? $this->entityType?->slug),
            'name' => $displayName,
            'display_name' => $displayName,
            'status' => $this->status,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    /**
     * Resolve the best human-readable label for this entity from its loaded relations.
     *
     * @return string
     */
    protected function resolveDisplayName(): string
    {
        if ($this->relationLoaded('user') && $this->user) {
            $userName = $this->user->name ?? $this->user->username;

            if (is_string($userName) && trim($userName) !== '') {
                return trim($userName);
            }
        }

        if ($this->relationLoaded('store') && $this->store) {
            $storeName = $this->store->commercial_name ?? $this->store->slug;

            if (is_string($storeName) && trim($storeName) !== '') {
                return trim($storeName);
            }
        }

        if ($this->relationLoaded('actors') && $this->actors->isNotEmpty()) {
            $actorName = $this->actors->first()?->display_name;

            if (is_string($actorName) && trim($actorName) !== '') {
                return trim($actorName);
            }
        }

        if ($this->relationLoaded('entityType') && $this->entityType) {
            $typeLabel = $this->entityType->name ?? $this->entityType->slug;

            if (is_string($typeLabel) && trim($typeLabel) !== '') {
                return trim($typeLabel) . " #{$this->id}";
            }
        }

        return "#{$this->id}";
    }
}
